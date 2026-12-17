<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Carbon\Carbon;
use Illuminate\Http\Request;

class CitizenStatisticsController extends Controller
{
    public function index(Request $request)
    {
        $period = $request->input('period', 'week');
        $allowedPeriods = ['today', 'week', 'month', 'custom'];
        if (!in_array($period, $allowedPeriods, true)) {
            $period = 'week';
        }

        $today = now()->startOfDay();
        switch ($period) {
            case 'today':
                $startDate = $today->copy();
                $endDate = $today->copy()->endOfDay();
                break;
            case 'month':
                $startDate = $today->copy()->startOfMonth();
                $endDate = $today->copy()->endOfDay();
                break;
            case 'custom':
                $validated = $request->validate([
                    'start_date' => ['required', 'date'],
                    'end_date' => ['required', 'date', 'after_or_equal:start_date'],
                ]);
                $startDate = Carbon::parse($validated['start_date'])->startOfDay();
                $endDate = Carbon::parse($validated['end_date'])->endOfDay();
                break;
            default:
                $startDate = $today->copy()->startOfWeek();
                $endDate = $today->copy()->endOfDay();
                break;
        }

        $category = $request->input('category');
        if (!array_key_exists($category, Report::CATEGORIES)) {
            $category = null;
        }

        $kecamatan = $request->input('kecamatan');
        $availableKecamatan = Report::query()
            ->whereNotNull('kecamatan')
            ->where('kecamatan', '<>', '')
            ->distinct()
            ->orderBy('kecamatan')
            ->pluck('kecamatan');
        if ($kecamatan && !$availableKecamatan->contains($kecamatan)) {
            $kecamatan = null;
        }

        // Statistik ini menghitung laporan warga yang masuk, bukan kasus kriminal terkonfirmasi.
        $reports = Report::query()
            ->whereBetween('created_at', [$startDate, $endDate])
            ->when($category, fn ($query) => $query->where('category', $category))
            ->when($kecamatan, fn ($query) => $query->where('kecamatan', $kecamatan));

        $totalReports = (clone $reports)->count();
        $categoryTotals = (clone $reports)
            ->selectRaw('category, COUNT(*) as total')
            ->groupBy('category')
            ->pluck('total', 'category');

        $categoryStatistics = collect(Report::CATEGORIES)->map(
            fn ($label, $key) => [
                'key' => $key,
                'label' => $label,
                'total' => (int) $categoryTotals->get($key, 0),
            ]
        )->values();

        $dailyTotals = (clone $reports)
            ->selectRaw('DATE(created_at) as report_date, COUNT(*) as total')
            ->groupBy('report_date')
            ->orderBy('report_date')
            ->pluck('total', 'report_date');

        $trendStatistics = collect();
        $cursor = $startDate->copy()->startOfDay();
        $lastDay = $endDate->copy()->startOfDay();
        while ($cursor->lte($lastDay)) {
            $key = $cursor->toDateString();
            $trendStatistics->push([
                'label' => $cursor->translatedFormat('d M'),
                'total' => (int) $dailyTotals->get($key, 0),
            ]);
            $cursor->addDay();
        }

        $districtStatistics = (clone $reports)
            ->whereNotNull('kecamatan')
            ->where('kecamatan', '<>', '')
            ->selectRaw('kecamatan, COUNT(*) as total')
            ->groupBy('kecamatan')
            ->orderByDesc('total')
            ->limit(8)
            ->get();

        $topCategories = $categoryStatistics->sortByDesc('total')->values();

        return view('citizen.statistics.index', compact(
            'period', 'startDate', 'endDate', 'category', 'kecamatan',
            'availableKecamatan', 'totalReports', 'categoryStatistics',
            'trendStatistics', 'districtStatistics', 'topCategories'
        ));
    }
}
