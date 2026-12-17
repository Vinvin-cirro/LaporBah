<?php

namespace App\Services\Navigation;

use Illuminate\Support\Collection;

class RiskCalculationService
{
    /** Assess every report against every route segment, not only route vertices. */
    public function assessRoute(array $coordinates, Collection $reports, float $radiusMeters = 300): array
    {
        $hits = [];
        $exposureScore = 0.0;
        foreach ($reports as $report) {
            $point = ['lat' => (float) $report->latitude, 'lng' => (float) $report->longitude];
            $minimum = INF;
            for ($i = 0, $count = count($coordinates) - 1; $i < $count; $i++) {
                if (!isset($coordinates[$i][0], $coordinates[$i][1], $coordinates[$i + 1][0], $coordinates[$i + 1][1])) continue;
                $minimum = min($minimum, $this->pointToSegmentMeters(
                    $point,
                    ['lng' => (float) $coordinates[$i][0], 'lat' => (float) $coordinates[$i][1]],
                    ['lng' => (float) $coordinates[$i + 1][0], 'lat' => (float) $coordinates[$i + 1][1]]
                ));
            }
            if ($minimum <= $radiusMeters) {
                $exposureScore += max(0, $radiusMeters - $minimum);
                $hits[] = [
                    'report_id' => $report->id,
                    'category' => $report->category,
                    'distance_meters' => (int) round($minimum),
                ];
            }
        }

        return ['count' => count($hits), 'exposure_score' => $exposureScore, 'reports' => $hits, 'radius_meters' => $radiusMeters];
    }

    /** Build two detour waypoints on one side of the closest route segment. */
    public function detourWaypoints(array $coordinates, object $report, float $radiusMeters = 300, float $scale = 1.0): array
    {
        $p = ['lat' => (float) $report->latitude, 'lng' => (float) $report->longitude];
        $best = null;
        $bestDistance = INF;
        for ($i = 0, $count = count($coordinates) - 1; $i < $count; $i++) {
            $a = ['lng' => (float) $coordinates[$i][0], 'lat' => (float) $coordinates[$i][1]];
            $b = ['lng' => (float) $coordinates[$i + 1][0], 'lat' => (float) $coordinates[$i + 1][1]];
            $distance = $this->pointToSegmentMeters($p, $a, $b);
            if ($distance < $bestDistance) { $bestDistance = $distance; $best = [$a, $b]; }
        }
        if (!$best) return [];

        [$a, $b] = $best;
        $latScale = 111320.0;
        $lngScale = 111320.0 * cos(deg2rad($p['lat']));
        $dx = ($b['lng'] - $a['lng']) * $lngScale;
        $dy = ($b['lat'] - $a['lat']) * $latScale;
        $length = max(1.0, hypot($dx, $dy));
        $ux = $dx / $length; $uy = $dy / $length;
        $offset = $radiusMeters * 1.65 * $scale;
        $along = $radiusMeters * 0.95 * $scale;
        $candidates = [];
        foreach ([1, -1] as $side) {
            $points = [];
            foreach ([-1, 1] as $direction) {
                $x = $p['lng'] * $lngScale + ($ux * $along * $direction) + (-$uy * $offset * $side);
                $y = $p['lat'] * $latScale + ($uy * $along * $direction) + ($ux * $offset * $side);
                $points[] = ['longitude' => $x / $lngScale, 'latitude' => $y / $latScale];
            }
            $candidates[] = $points;
        }
        return $candidates;
    }

    private function pointToSegmentMeters(array $p, array $a, array $b): float
    {
        $latScale = 111320.0;
        $lngScale = 111320.0 * cos(deg2rad($p['lat']));
        $px = $p['lng'] * $lngScale; $py = $p['lat'] * $latScale;
        $ax = $a['lng'] * $lngScale; $ay = $a['lat'] * $latScale;
        $bx = $b['lng'] * $lngScale; $by = $b['lat'] * $latScale;
        $dx = $bx - $ax; $dy = $by - $ay;
        $length = $dx * $dx + $dy * $dy;
        $t = $length > 0 ? max(0, min(1, (($px - $ax) * $dx + ($py - $ay) * $dy) / $length)) : 0;
        return hypot($px - ($ax + $t * $dx), $py - ($ay + $t * $dy));
    }
}
