<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CitizenActivityController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        // Statistik laporan milik warga yang sedang login
        $totalReports = $user->reports()->count();

        $reviewReports = $user->reports()
            ->whereIn('status', [
                'pending',
                'verifying',
                'awaiting_approval',
                'verified',
            ])
            ->count();

        $processReports = $user->reports()
            ->where('status', 'investigating')
            ->count();

        $completedReports = $user->reports()
            ->where('status', 'resolved')
            ->count();

        // Riwayat laporan terbaru
        $reports = $user->reports()
            ->latest()
            ->get();

        return view('citizen.activities', compact(
            'user',
            'reports',
            'totalReports',
            'reviewReports',
            'processReports',
            'completedReports'
        ));
    }
}
