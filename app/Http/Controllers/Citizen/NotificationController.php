<?php

namespace App\Http\Controllers\Citizen;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $category = $request->query('category');

        $notificationsQuery = $user->notifications()->latest();

        if (in_array($category, ['laporan', 'wilayah', 'pengumuman'])) {
            $notificationsQuery->where('data->category', $category);
        }

        $notifications = $notificationsQuery->paginate(15);

        $counts = [
            'all' => $user->notifications()->count(),

            'laporan' => $user->notifications()
                ->where('data->category', 'laporan')
                ->count(),

            'wilayah' => $user->notifications()
                ->where('data->category', 'wilayah')
                ->count(),

            'pengumuman' => $user->notifications()
                ->where('data->category', 'pengumuman')
                ->count(),
        ];

        return view('citizen.notifications.index', compact(
            'notifications',
            'counts'
        ));
    }

    public function open(Request $request, string $notification)
    {
        $item = $request->user()
            ->notifications()
            ->whereKey($notification)
            ->firstOrFail();

        $item->markAsRead();

        $trackingCode = data_get($item->data, 'tracking_code');
        if ($trackingCode) {
            return redirect()->route('reports.track', $trackingCode);
        }

        $destination = data_get($item->data, 'url');
        if (is_string($destination) && str_starts_with($destination, url('/'))) {
            return redirect()->away($destination);
        }

        return redirect()->route('citizen.notifications');
    }

    public function markAsRead(Request $request, string $notification)
    {
        $item = $request->user()
            ->notifications()
            ->whereKey($notification)
            ->firstOrFail();

        $item->markAsRead();

        return back()->with('success', 'Notifikasi ditandai sudah dibaca.');
    }

    public function markAllAsRead(Request $request)
    {
        $request->user()
            ->unreadNotifications()
            ->update(['read_at' => now()]);

        return back()->with('success', 'Semua notifikasi sudah dibaca.');
    }
}