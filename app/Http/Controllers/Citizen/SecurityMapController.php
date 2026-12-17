<?php

namespace App\Http\Controllers\Citizen;

use App\Http\Controllers\Controller;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class SecurityMapController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'category' => 'nullable|in:pju_rusak,area_gelap,begal_curas,lain_lain',
            'period' => 'nullable|in:7,30,90,all',
            'risk' => 'nullable|in:high,medium,low,noise',
            'search' => 'nullable|string|max:150',
        ]);

        $period = $request->input('period', '30');
        $category = $request->input('category');
        $risk = $request->input('risk');
        $search = trim((string) $request->input('search', ''));

        // Hanya tampilkan laporan yang sudah terverifikasi
        // atau sedang / sudah ditangani.   
        $reports = Report::query()
            ->whereIn('status', [
                'verified',
                'investigating',
                'resolved',
            ])
            ->when($category, fn ($q) =>
                $q->where('category', $category)
            )
            ->when($period !== 'all', function ($q) use ($period) {
                $q->where(
                    'created_at',
                    '>=',
                    Carbon::now()->subDays((int) $period)
                );
            })
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('kecamatan', 'like', "%{$search}%")
                        ->orWhere('location_name', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->get([
                'id',
                'category',
                'latitude',
                'longitude',
                'location_name',
                'status',
                'created_at',
                'kecamatan',
            ]);

        // Statistik per kecamatan
        $districtStats = $reports
            ->groupBy(function ($report) {
                return Str::lower(trim($report->kecamatan ?? ''));
            })
            ->map(function ($items, $district) {

                $total = $items->count();

                $riskLevel = match (true) {
                    $total >= 10 => 'high',
                    $total >= 5 => 'medium',
                    $total >= 3 => 'low',
                    default => 'noise',
                };

                return [
                    'name' => $items->first()->kecamatan ?: 'Tidak diketahui',
                    'total' => $total,
                    'risk' => $riskLevel,

                    'categories' => [
                        'pju_rusak' => $items->where('category', 'pju_rusak')->count(),
                        'area_gelap' => $items->where('category', 'area_gelap')->count(),
                        'begal_curas' => $items->where('category', 'begal_curas')->count(),
                        'lain_lain' => $items->where('category', 'lain_lain')->count(),
                    ],

                    'investigating' => $items->where('status', 'investigating')->count(),
                    'resolved' => $items->where('status', 'resolved')->count(),

                    'latest' => $items->first()?->created_at?->format('d M, H.i') . ' WIB',
                ];
            });

        // Filter tingkat aktivitas berdasarkan kecamatan
        if ($risk) {
            $districtStats = $districtStats
                ->filter(fn ($district) => $district['risk'] === $risk);
        }

        // Hanya laporan dari kecamatan yang sesuai filter risiko
        if ($risk) {
            $visibleDistricts = $districtStats->keys();

            $reports = $reports->filter(function ($report) use ($visibleDistricts) {
                $key = Str::lower(trim($report->kecamatan ?? ''));

                return $visibleDistricts->contains($key);
            })->values();
        }

        // Statistik keseluruhan dari laporan yang ditampilkan
        $statistics = [
            'total' => $reports->count(),
            'pju_rusak' => $reports->where('category', 'pju_rusak')->count(),
            'area_gelap' => $reports->where('category', 'area_gelap')->count(),
            'begal_curas' => $reports->where('category', 'begal_curas')->count(),
            'lain_lain' => $reports->where('category', 'lain_lain')->count(),
            'investigating' => $reports->where('status', 'investigating')->count(),
            'resolved' => $reports->where('status', 'resolved')->count(),
        ];

        return view('citizen.security-map.index', [
            'mapReports' => $reports->values(),
            'districtStats' => $districtStats,
            'statistics' => $statistics,

            'selectedCategory' => $category,
            'selectedPeriod' => $period,
            'selectedRisk' => $risk,
            'search' => $search,
        ]);
    }
}
