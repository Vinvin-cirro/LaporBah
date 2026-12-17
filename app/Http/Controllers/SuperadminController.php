<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\Report;
use App\Models\ReportAssignment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class SuperadminController extends Controller
{
    public function dashboard()
    {
        $statusCounts = Report::query()
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')->pluck('total', 'status');

        $statistics = [
            'total_reports' => Report::count(),
            'pending_reports' => $statusCounts->get('pending', 0),
            'investigating_reports' => $statusCounts->get('investigating', 0),
            'resolved_reports' => $statusCounts->get('resolved', 0),
            'total_users' => User::count(),
            'citizens' => User::where('role', 'citizen')->count(),
            'officers' => User::where('role', 'officer')->count(),
            'governance' => User::where('role', 'governance')->count(),
            'superadmins' => User::where('role', 'superadmin')->count(),
            'active_assignments' => ReportAssignment::whereNull('ended_at')->count(),
            'areas' => Area::count(),
        ];

        $recentReports = Report::with('user:id,name')->latest()->take(8)->get();
        $recentUsers = User::latest()->take(6)->get();

        return view('superadmin.dashboard', compact('statistics', 'recentReports', 'recentUsers'));
    }

    public function users(Request $request)
    {
        $query = User::query()->latest();

        if ($request->filled('q')) {
            $term = $request->string('q')->toString();
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', "%{$term}%")
                    ->orWhere('email', 'like', "%{$term}%");
            });
        }

        if ($request->filled('role') && in_array($request->role, ['citizen', 'officer', 'governance', 'superadmin'], true)) {
            $query->where('role', $request->role);
        }

        $users = $query->paginate(15)->withQueryString();
        $counts = User::query()->select('role', DB::raw('COUNT(*) as total'))
            ->groupBy('role')->pluck('total', 'role');

        return view('superadmin.users.index', compact('users', 'counts'));
    }

    public function updateRole(Request $request, User $user)
    {
        $request->validate([
            'role' => ['required', Rule::in(['citizen', 'officer', 'governance', 'superadmin'])],
        ]);

        if ($user->is($request->user())) {
            return back()->with('error', 'Role akun yang sedang digunakan tidak dapat diubah.');
        }

        $user->forceFill(['role' => $request->role])->save();

        return back()->with('success', 'Role akun berhasil diperbarui.');
    }

    public function destroyUser(Request $request, User $user)
    {
        if ($user->is($request->user())) {
            return back()->with('error', 'Akun yang sedang digunakan tidak dapat dihapus.');
        }

        if ($user->reports()->exists()) {
            return back()->with('error', 'Akun memiliki riwayat laporan sehingga tidak dapat dihapus.');
        }

        $user->delete();

        return back()->with('success', 'Akun berhasil dihapus.');
    }

    public function settings()
    {
        $settings = DB::table('app_settings')->pluck('value', 'key');

        return view('superadmin.settings', compact('settings'));
    }

    public function updateSettings(Request $request)
    {
        $validated = $request->validate([
            'app_name' => ['required', 'string', 'max:80'],
            'tagline' => ['nullable', 'string', 'max:160'],
            'city_name' => ['required', 'string', 'max:100'],
            'public_notice' => ['nullable', 'string', 'max:500'],
        ]);

        foreach ($validated as $key => $value) {
            DB::table('app_settings')->updateOrInsert(
                ['key' => $key],
                ['value' => $value, 'updated_at' => now(), 'created_at' => now()]
            );
        }

        return back()->with('success', 'Pengaturan aplikasi berhasil disimpan.');
    }
}
