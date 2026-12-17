<?php

namespace App\Http\Controllers;

use App\Models\ReportAssignment;
use App\Models\Team;
use App\Models\OfficerTaskUpdate;
use App\Models\ReportUpdate;
use App\Notifications\ReportStatusNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class GovernanceOperationController extends Controller
{
    public function verify(Request $request, ReportAssignment $assignment)
    {
        abort_unless($assignment->assignment_type !== 'inspection', 422, 'Tugas inspeksi harus ditinjau melalui keputusan verifikasi laporan.');
        abort_unless($assignment->status === 'awaiting_confirmation' && $assignment->ended_at === null, 422, 'Penugasan belum menunggu konfirmasi.');

        $report = $assignment->report;
        abort_unless($report, 404, 'Laporan tidak ditemukan.');
        $oldStatus = $report->status;
        $newStatus = $oldStatus === 'investigating' ? 'resolved' : $oldStatus;

        DB::transaction(function () use ($assignment, $request, $report, $oldStatus, $newStatus) {
            $lockedAssignment = ReportAssignment::query()->lockForUpdate()->findOrFail($assignment->id);
            $lockedAssignment->update([
                'status' => 'completed',
                'completed_at' => now(),
                'ended_at' => now(),
            ]);

            OfficerTaskUpdate::create([
                'report_assignment_id' => $lockedAssignment->id,
                'user_id' => $request->user()->id,
                'event' => 'supervisor_verified',
                'note' => 'Governance memverifikasi hasil pekerjaan petugas.',
            ]);

            if ($newStatus !== $oldStatus) {
                $lockedReport = $report->newQuery()->lockForUpdate()->findOrFail($report->id);
                $lockedReport->update(['status' => $newStatus]);

                ReportUpdate::create([
                    'report_id' => $lockedReport->id,
                    'updated_by' => $request->user()->id,
                    'old_status' => $oldStatus,
                    'new_status' => $newStatus,
                    'action' => 'status_change',
                    'note' => 'Hasil penanganan petugas telah diverifikasi oleh Governance.',
                ]);
            }
        });

        if ($report->user_id && $newStatus !== $oldStatus) {
            $report->user?->notify(new ReportStatusNotification(
                report: $report->fresh(),
                oldStatus: $oldStatus,
                newStatus: $newStatus,
                action: 'status_change'
            ));
        }

        return back()->with('success', $newStatus === 'resolved'
            ? 'Hasil pekerjaan berhasil diverifikasi. Laporan masyarakat telah diselesaikan.'
            : 'Penyelesaian tugas berhasil diverifikasi.');
    }

    public function reviewInspection(Request $request, ReportAssignment $assignment)
    {
        $data = $request->validate([
            'decision' => ['required', 'in:verify,reject,reinspect'],
            'review_note' => ['required', 'string', 'max:2000'],
        ]);

        abort_unless($assignment->assignment_type === 'inspection', 422, 'Penugasan ini bukan inspeksi laporan.');
        abort_unless($assignment->ended_at === null && $assignment->status === 'awaiting_confirmation', 422, 'Hasil inspeksi belum siap ditinjau.');

        $report = $assignment->report;
        abort_unless($report && $report->status === 'awaiting_approval', 422, 'Laporan tidak sedang menunggu persetujuan hasil inspeksi.');

        $oldStatus = $report->status;
        $newStatus = match ($data['decision']) {
            'verify' => 'verified',
            'reject' => 'rejected',
            'reinspect' => 'verifying',
        };

        $message = DB::transaction(function () use ($assignment, $request, $data, $report, $oldStatus, $newStatus) {
            $lockedAssignment = ReportAssignment::query()->lockForUpdate()->findOrFail($assignment->id);
            $lockedReport = $report->newQuery()->lockForUpdate()->findOrFail($report->id);

            if ($data['decision'] === 'reinspect') {
                $lockedAssignment->update([
                    'status' => 'in_progress',
                    'completion_requested_at' => null,
                ]);
                $event = 'inspection_recheck_requested';
                $message = 'Pemeriksaan ulang diminta. Tugas dikembalikan kepada Officer.';
            } else {
                $lockedAssignment->update([
                    'status' => 'completed',
                    'completed_at' => now(),
                    'ended_at' => now(),
                ]);
                $event = $data['decision'] === 'verify' ? 'inspection_verified' : 'inspection_rejected';
                $message = $data['decision'] === 'verify'
                    ? 'Hasil inspeksi disetujui dan laporan berhasil diverifikasi.'
                    : 'Laporan ditolak berdasarkan hasil inspeksi.';
            }

            $lockedReport->update(['status' => $newStatus]);

            ReportUpdate::create([
                'report_id' => $lockedReport->id,
                'updated_by' => $request->user()->id,
                'old_status' => $oldStatus,
                'new_status' => $newStatus,
                'action' => match ($data['decision']) {
                    'verify' => 'verify_after_inspection',
                    'reject' => 'reject_after_inspection',
                    'reinspect' => 'reinspect',
                },
                'note' => $data['review_note'],
            ]);

            OfficerTaskUpdate::create([
                'report_assignment_id' => $lockedAssignment->id,
                'user_id' => $request->user()->id,
                'event' => $event,
                'note' => $data['review_note'],
            ]);

            return $message;
        });

        if ($report->user_id) {
            $report->user?->notify(new ReportStatusNotification(
                report: $report->fresh(),
                oldStatus: $oldStatus,
                newStatus: $newStatus,
                action: $data['decision'] === 'reinspect' ? 'reinspect' : $data['decision']
            ));
        }

        $route = request()->routeIs('superadmin.*')
            ? 'superadmin.reports.show'
            : 'governance.reports.show';

        return redirect()->route(
            $route,
            $assignment->report_id
        )->with('success', $message);
    }

    public function index(Request $request)
    {
        $activeAssignmentCount = ReportAssignment::whereNull('ended_at')->where('status', '!=', 'completed')
            ->count();

        $activeAssignments = ReportAssignment::query()->with('team.members:id')->whereNull('ended_at')->where('status', '!=', 'completed')->get();
        $activeOfficerCount = $activeAssignments->flatMap(fn ($assignment) => $assignment->team?->members->pluck('id') ?? collect([$assignment->officer_id]))->unique()->count();

        $investigatingCount = ReportAssignment::whereNull('ended_at')->where('status', '!=', 'completed')
            ->whereHas('report', function ($query) {
                $query->where('status', 'investigating');
            })
            ->count();
        $assignments = ReportAssignment::query()
            ->with([
                'report',
                'officer',
                'team.members',
                'assigner',
            ])
            ->whereNull('ended_at')
            ->where('status', '!=', 'completed')
            ->latest('assigned_at')
            ->paginate(15);

        $view = request()->routeIs('superadmin.*')
            ? 'superadmin.operations.index'
            : 'governance.operations.index';

        return view($view, compact(
            'assignments',
            'activeAssignmentCount',
            'activeOfficerCount',
            'investigatingCount'
        ));
    }
}
