<?php

namespace App\Http\Controllers\Citizen;

use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Services\Navigation\RouteCalculationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class SafeNavigationController extends Controller
{
    public function __construct(private RouteCalculationService $routeCalculation) {}

    public function index()
    {
        return view('citizen.navigation.index');
    }

    public function reports(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'categories' => ['required', 'array', 'min:1'],
            'categories.*' => ['required', 'in:pju_rusak,area_gelap,begal_curas,lain_lain'],
            'period' => ['nullable', 'in:7,30,90,all'],
        ]);
        $reports = $this->selectedReports($validated['categories'], $validated['period'] ?? '90');
        return response()->json([
            'data' => $reports->map(fn (Report $report) => [
                'id' => $report->id, 'category' => $report->category,
                'category_label' => $report->category_label,
                'latitude' => (float) $report->latitude, 'longitude' => (float) $report->longitude,
                'location_name' => $report->location_name, 'kecamatan' => $report->kecamatan,
                'status' => $report->status, 'created_at' => $report->created_at?->toIso8601String(),
            ])->values(),
            'meta' => ['total' => $reports->count(), 'period' => $validated['period'] ?? '90'],
        ]);
    }

    public function routes(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'origin.latitude' => ['required', 'numeric', 'between:-90,90'],
            'origin.longitude' => ['required', 'numeric', 'between:-180,180'],
            'destination.latitude' => ['required', 'numeric', 'between:-90,90'],
            'destination.longitude' => ['required', 'numeric', 'between:-180,180'],
            'categories' => ['required', 'array', 'min:1'],
            'categories.*' => ['required', 'in:pju_rusak,area_gelap,begal_curas,lain_lain'],
            'period' => ['nullable', 'in:7,30,90,all'],
        ]);
        $reports = $this->selectedReports($validated['categories'], $validated['period'] ?? '90');
        return response()->json($this->routeCalculation->calculate(
            $validated['origin'], $validated['destination'], $reports
        ));
    }

    private function selectedReports(array $categories, string $period)
    {
        return Report::query()
            ->whereIn('status', ['verified', 'investigating'])
            ->whereIn('category', $categories)
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->when(
                $period !== 'all',
                fn ($query) => $query->where(
                    'created_at',
                    '>=',
                    Carbon::now()->subDays((int) $period)
                )
            )
            ->latest('created_at')
            ->get([
                'id',
                'category',
                'latitude',
                'longitude',
                'location_name',
                'kecamatan',
                'status',
                'created_at'
            ]);
    }
}
