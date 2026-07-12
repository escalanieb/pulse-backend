<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\NewsItem;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ExportController extends Controller
{
    /**
     * GET /api/exports/csv
     */
    public function csv(Request $request): Response
    {
        $items = NewsItem::published()
            ->orderByDesc('published_at')
            ->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="public_pulse_export_' . now()->format('Y-m-d') . '.csv"',
        ];

        $columns = [
            'id', 'outlet_name', 'platform', 'source_type', 'region', 'province', 'city',
            'title', 'author', 'url', 'published_at', 'topic', 'sentiment',
            'summary', 'public_reaction_summary', 'key_narratives',
            'regional_observation', 'analyst_notes', 'recommended_response',
            'reactions', 'comments', 'shares', 'views',
            'status', 'encoded_by', 'reviewed_by', 'approved_by', 'created_at',
        ];

        $callback = function () use ($items, $columns) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, $columns);
            foreach ($items as $item) {
                $row = [];
                foreach ($columns as $col) {
                    $value = $item->$col;
                    if (is_array($value)) {
                        $value = implode(', ', $value);
                    }
                    $row[] = $value;
                }
                fputcsv($handle, $row);
            }
            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }
}
