<?php

namespace App\Services\Navigation;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class RouteCalculationService
{
    private const AVOID_RADIUS_METERS = 300;
    private const CIRCLE_SEGMENTS = 32;

    public function __construct(
        private RiskCalculationService $riskCalculation
    ) {}

    public function calculate(
        array $origin,
        array $destination,
        Collection $reports
    ): array {
        $points = [$origin, $destination];

        // 1. Ambil rute tercepat tanpa penghindaran.
        $fastestCandidates = $this->requestRoutes($points);

        $fastest = collect($fastestCandidates)
            ->sortBy('duration')
            ->first();

        if (!$fastest) {
            throw new RuntimeException(
                'GraphHopper tidak menemukan rute yang dapat dilalui.'
            );
        }

        $fastest = $this->withRisk($fastest, $reports);
        $fastest['label'] = 'Rute tercepat';

        // 2. Cari rute yang menghindari polygon laporan.
        $recommended = null;
        $avoidanceError = null;

        try {
            $safeCandidates = $this->requestRoutes(
                $points,
                $reports
            );

            $safeCandidates = collect($safeCandidates)
                ->map(fn ($route) => $this->withRisk($route, $reports))
                ->filter(fn ($route) => $route['risk']['count'] === 0)
                ->sortBy('duration')
                ->values();

            $recommended = $safeCandidates->first();

            if ($recommended) {
                $recommended['label'] = 'Rute penghindaran';
                $recommended['avoid_compliant'] = true;
            }
        } catch (RuntimeException $exception) {
            $avoidanceError = $exception->getMessage();
        }

        // 3. Siapkan hasil.
        $routes = collect([
            $recommended,
            $fastest,
        ])
            ->filter()
            ->unique(
                fn ($route) => md5(
                    json_encode($route['geometry']['coordinates'])
                )
            )
            ->values();

        return [
            'routes' => $routes,
            'recommended' => $recommended,
            'fastest' => $fastest,
            'alternative' => null,

            'avoid_radius_meters' => self::AVOID_RADIUS_METERS,

            'avoid_compliant' => (bool) $recommended,

            'source' => 'Local GraphHopper with GeoJSON risk-area avoidance',

            'message' => $recommended
                ? 'Rute rekomendasi berhasil menghindari seluruh zona risiko terpilih.'
                : 'Belum ditemukan rute yang sepenuhnya menghindari zona risiko. Rute tercepat ditampilkan dengan peringatan.',

            'avoidance_error' => $avoidanceError,
        ];
    }

    /**
     * Request routes from local GraphHopper.
     *
     * If reports are provided, generate GeoJSON risk polygons
     * and block roads inside those areas.
     */
    private function requestRoutes(
        array $points,
        ?Collection $reports = null
    ): array {
        $requestPoints = collect($points)
            ->map(fn ($point) => [
                (float) $point['longitude'],
                (float) $point['latitude'],
            ])
            ->values()
            ->all();

        $body = [
            'points' => $requestPoints,
            'profile' => 'car',
            'points_encoded' => false,
            'instructions' => false,
        ];

        // Dynamic custom model for risk avoidance.
        if ($reports !== null && $reports->isNotEmpty()) {
            $features = [];
            $priorityRules = [];

            foreach ($reports->values() as $index => $report) {
                $areaId = 'risk_' . ($index + 1);

                $features[] = [
                    'type' => 'Feature',
                    'id' => $areaId,
                    'properties' => new \stdClass(),
                    'geometry' => [
                        'type' => 'Polygon',
                        'coordinates' => [
                            $this->createCirclePolygon(
                                (float) $report->latitude,
                                (float) $report->longitude,
                                self::AVOID_RADIUS_METERS
                            ),
                        ],
                    ],
                ];

                $priorityRules[] = [
                    'if' => 'in_' . $areaId,
                    'multiply_by' => '0',
                ];
            }

            $body['ch.disable'] = true;

            $body['custom_model'] = [
                'priority' => $priorityRules,
                'areas' => [
                    'type' => 'FeatureCollection',
                    'features' => $features,
                ],
            ];
        }

        $baseUrl = rtrim(
            config('services.graphhopper.url'),
            '/'
        );

        $response = Http::timeout(60)
            ->acceptJson()
            ->post($baseUrl . '/route', $body);

        if (!$response->successful()) {
            $message = $response->json('message')
                ?? $response->body();

            throw new RuntimeException(
                'GraphHopper error: ' . $message
            );
        }

        $paths = $response->json('paths', []);

        if (empty($paths)) {
            throw new RuntimeException(
                'GraphHopper tidak mengembalikan rute.'
            );
        }

        return collect($paths)->map(
            function ($path, $index) {
                $geometry = $path['points'] ?? null;

                if (
                    !is_array($geometry) ||
                    empty($geometry['coordinates'])
                ) {
                    throw new RuntimeException(
                        'Geometri rute GraphHopper tidak valid.'
                    );
                }

                return [
                    'id' => $index,
                    'distance' => (float) ($path['distance'] ?? 0),
                    // GraphHopper time is milliseconds.
                    // Existing frontend expects duration in seconds.
                    'duration' => (float) ($path['time'] ?? 0) / 1000,
                    'weight' => (float) ($path['weight'] ?? 0),
                    'geometry' => $geometry,
                ];
            }
        )->all();
    }

    /**
     * Create a circular GeoJSON polygon around one report.
     *
     * GeoJSON coordinate order: [longitude, latitude].
     */
    private function createCirclePolygon(
        float $latitude,
        float $longitude,
        float $radiusMeters
    ): array {
        $latRadius = $radiusMeters / 111320;

        $longitudeScale = max(
            0.000001,
            cos(deg2rad($latitude))
        );

        $lngRadius = $radiusMeters / (
            111320 * $longitudeScale
        );

        $coordinates = [];

        for (
            $i = 0;
            $i < self::CIRCLE_SEGMENTS;
            $i++
        ) {
            $angle = 2 * M_PI * $i / self::CIRCLE_SEGMENTS;

            $coordinates[] = [
                $longitude + cos($angle) * $lngRadius,
                $latitude + sin($angle) * $latRadius,
            ];
        }

        // Close the polygon ring.
        $coordinates[] = $coordinates[0];

        return $coordinates;
    }

    /**
     * Validate the route against all selected reports.
     */
    private function withRisk(
        array $route,
        Collection $reports
    ): array {
        $route['risk'] = $this->riskCalculation->assessRoute(
            $route['geometry']['coordinates'],
            $reports,
            self::AVOID_RADIUS_METERS
        );

        $route['avoid_compliant'] =
            $route['risk']['count'] === 0;

        return $route;
    }
}
