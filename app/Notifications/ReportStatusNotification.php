<?php

namespace App\Notifications;

use App\Models\Report;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ReportStatusNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Report $report,
        public string $oldStatus,
        public string $newStatus,
        public ?string $action = null
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        $messages = [
            'verifying' => [
                'title' => 'Laporan sedang diperiksa',
                'message' => 'Laporan kamu sedang diperiksa oleh petugas terkait.',
            ],
            'awaiting_approval' => [
                'title' => 'Pemeriksaan laporan selesai',
                'message' => 'Hasil pemeriksaan laporan kamu sedang menunggu persetujuan.',
            ],
            'verified' => [
                'title' => 'Laporan berhasil diverifikasi',
                'message' => 'Laporan kamu telah diverifikasi dan diteruskan untuk tindak lanjut.',
            ],
            'investigating' => [
                'title' => 'Penanganan laporan dimulai',
                'message' => 'Laporan kamu sedang ditindaklanjuti oleh petugas.',
            ],
            'resolved' => [
                'title' => 'Laporan berhasil diselesaikan',
                'message' => 'Penanganan laporan kamu telah selesai.',
            ],
            'rejected' => [
                'title' => 'Laporan tidak dapat diproses',
                'message' => 'Laporan kamu ditolak. Silakan periksa detail laporan untuk informasi lebih lanjut.',
            ],
        ];

        if ($this->action === 'request_info') {
            $title = 'Informasi tambahan diperlukan';
            $message = 'Laporan kamu membutuhkan informasi tambahan. Silakan periksa detail laporan.';
        } elseif ($this->action === 'mark_duplicate') {
            $title = 'Laporan ditandai sebagai duplikat';
            $message = 'Laporan kamu ditandai sebagai laporan duplikat.';
        } else {
            $notification = $messages[$this->newStatus] ?? [
                'title' => 'Pembaruan laporan',
                'message' => 'Status laporan kamu telah diperbarui.',
            ];

            $title = $notification['title'];
            $message = $notification['message'];
        }

        return [
            'category' => 'laporan',
            'title' => $title,
            'message' => $message,
            'report_id' => $this->report->id,
            'tracking_code' => $this->report->tracking_code,
            'old_status' => $this->oldStatus,
            'new_status' => $this->newStatus,
            'url' => $this->report->tracking_code
                ? route('reports.track', $this->report->tracking_code)
                : null,
        ];
    }
}
