<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\NewsItem;
use Illuminate\Http\JsonResponse;

class AnalyticsController extends Controller
{
    private function publishedItems()
    {
        return NewsItem::published()->get();
    }

    /**
     * GET /api/analytics/summary
     */
    public function summary(): JsonResponse
    {
        $items = $this->publishedItems();
        $total = $items->count();

        $byTopic = $items->groupBy('topic')->map->count();
        $byRegion = $items->groupBy('region')->map->count();
        $bySentiment = $items->groupBy('sentiment')->map->count();

        $impCount = $byTopic['VP Sara Impeachment'] ?? 0;
        $floodCount = $byTopic['Flood Control'] ?? 0;

        $dominant = 'Equal Coverage';
        if ($impCount > $floodCount) $dominant = 'VP Sara Impeachment';
        elseif ($floodCount > $impCount) $dominant = 'Flood Control';

        $topOutlets = $items->groupBy('outlet_name')
            ->map->count()
            ->sortDesc()
            ->take(10)
            ->map(fn ($count, $name) => ['name' => $name, 'count' => $count])
            ->values();

        $dates = $items->pluck('published_at')->sort();

        return response()->json([
            'total' => $total,
            'byTopic' => $byTopic,
            'byRegion' => $byRegion,
            'bySentiment' => $bySentiment,
            'dominantIssue' => $dominant,
            'topOutlets' => $topOutlets,
            'coveragePeriod' => [
                'start' => $dates->first(),
                'end' => $dates->last(),
            ],
            'prevalence' => [
                'impeachment' => $total > 0 ? round(($impCount / $total) * 100, 2) : 0,
                'floodControl' => $total > 0 ? round(($floodCount / $total) * 100, 2) : 0,
                'both' => $total > 0 ? round((($byTopic['Both Issues'] ?? 0) / $total) * 100, 2) : 0,
            ],
        ]);
    }

    /**
     * GET /api/analytics/by-topic
     */
    public function byTopic(): JsonResponse
    {
        $items = $this->publishedItems();
        return response()->json(
            $items->groupBy('topic')->map->count()
        );
    }

    /**
     * GET /api/analytics/by-region
     */
    public function byRegion(): JsonResponse
    {
        $items = $this->publishedItems();
        $regions = [
            'NCR', 'CAR', 'Region I', 'Region II', 'Region III', 'Region IV-A',
            'MIMAROPA', 'Region V', 'Region VI', 'Region VII', 'Region VIII',
            'Region IX', 'Region X', 'Region XI', 'Region XII', 'Region XIII', 'BARMM',
        ];
        $result = [];

        foreach ($regions as $region) {
            $regionItems = $items->where('region', $region);
            $result[$region] = [
                'total' => $regionItems->count(),
                'byTopic' => $regionItems->groupBy('topic')->map->count(),
                'bySentiment' => $regionItems->groupBy('sentiment')->map->count(),
            ];
        }

        return response()->json($result);
    }

    /**
     * GET /api/analytics/by-sentiment
     */
    public function bySentiment(): JsonResponse
    {
        $items = $this->publishedItems();
        return response()->json(
            $items->groupBy('sentiment')->map->count()
        );
    }

    /**
     * GET /api/analytics/top-outlets
     */
    public function topOutlets(): JsonResponse
    {
        $items = $this->publishedItems();
        $outlets = $items->groupBy('outlet_name')
            ->map->count()
            ->sortDesc()
            ->take(10)
            ->map(fn ($count, $name) => ['name' => $name, 'count' => $count])
            ->values();

        return response()->json($outlets);
    }
}
