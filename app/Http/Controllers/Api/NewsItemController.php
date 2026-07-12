<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\NewsItem;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class NewsItemController extends Controller
{
    /**
     * GET /api/news-items
     * Supports filters: status, region, topic, sentiment, platform, date_from, date_to
     */
    public function index(Request $request): JsonResponse
    {
        $query = NewsItem::query();

        if ($request->has('status')) {
            $query->where('status', $request->status);
        } else {
            // Default: only return Published items to public
            if (!$request->has('admin')) {
                $query->published();
            }
        }

        if ($request->has('region')) {
            $query->byRegion($request->region);
        }
        if ($request->has('topic')) {
            $query->byTopic($request->topic);
        }
        if ($request->has('sentiment')) {
            $query->bySentiment($request->sentiment);
        }
        if ($request->has('platform')) {
            $query->where('platform', $request->platform);
        }
        if ($request->has('outlet')) {
            $query->where('outlet_name', 'like', "%{$request->outlet}%");
        }
        if ($request->has('date_from')) {
            $query->whereDate('published_at', '>=', $request->date_from);
        }
        if ($request->has('date_to')) {
            $query->whereDate('published_at', '<=', $request->date_to);
        }

        $items = $query->orderByDesc('published_at')->get();

        return response()->json($items);
    }

    /**
     * GET /api/news-items/{id}
     */
    public function show(NewsItem $newsItem): JsonResponse
    {
        return response()->json($newsItem);
    }

    /**
     * POST /api/news-items
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'outlet_name' => 'required|string',
            'platform' => 'required|in:News Website,Facebook,YouTube,X,TikTok,Other',
            'source_type' => 'required|in:Article,Social Media Post,Video,Comment Section',
            'region' => 'required|in:NCR,CAR,Region I,Region II,Region III,Region IV-A,MIMAROPA,Region V,Region VI,Region VII,Region VIII,Region IX,Region X,Region XI,Region XII,Region XIII,BARMM',
            'region_code' => 'required|string',
            'province' => 'nullable|string',
            'province_code' => 'nullable|string',
            'city' => 'nullable|string',
            'city_code' => 'nullable|string',
            'title' => 'required|string|min:5',
            'author' => 'nullable|string',
            'url' => 'required|url',
            'published_at' => 'required|date',
            'topic' => 'required|in:VP Sara Impeachment,Flood Control,Both Issues,Other',
            'sentiment' => 'required|in:Positive,Negative,Neutral,Mixed',
            'summary' => 'required|string|min:10',
            'public_reaction_summary' => 'nullable|string',
            'key_narratives' => 'nullable|array',
            'regional_observation' => 'nullable|string',
            'analyst_notes' => 'nullable|string',
            'recommended_response' => 'nullable|string',
            'reactions_like' => 'nullable|integer|min:0',
            'reactions_love' => 'nullable|integer|min:0',
            'reactions_haha' => 'nullable|integer|min:0',
            'reactions_wow' => 'nullable|integer|min:0',
            'reactions_angry' => 'nullable|integer|min:0',
            'comments' => 'nullable|integer|min:0',
            'shares' => 'nullable|integer|min:0',
            'views' => 'nullable|integer|min:0',
            'encoded_by' => 'required|string',
        ]);

        $validated['encoded_at'] = now()->toDateString();
        $validated['status'] = 'Draft';
        $validated['key_narratives'] = $validated['key_narratives'] ?? [];

        $item = NewsItem::create($validated);

        $this->log($item->id, 'created', null, $item->toArray(), $validated['encoded_by']);

        return response()->json($item, 201);
    }

    /**
     * PUT /api/news-items/{id}
     */
    public function update(Request $request, NewsItem $newsItem): JsonResponse
    {
        $old = $newsItem->toArray();
        $newsItem->update($request->all());
        $this->log($newsItem->id, 'updated', $old, $newsItem->fresh()->toArray(), $request->input('updated_by', 'System'));
        return response()->json($newsItem->fresh());
    }

    /**
     * DELETE /api/news-items/{id}
     */
    public function destroy(NewsItem $newsItem): JsonResponse
    {
        $newsItem->delete();
        return response()->json(['message' => 'Deleted']);
    }

    // ─── Status Transition Endpoints ────────────────────────────

    public function submitReview(Request $request, NewsItem $newsItem): JsonResponse
    {
        return $this->transition($newsItem, 'For Review', 'submitted_for_review', $request->input('by', 'Encoder'));
    }

    public function requestRevision(Request $request, NewsItem $newsItem): JsonResponse
    {
        return $this->transition($newsItem, 'Needs Revision', 'requested_revision', $request->input('by', 'Reviewer'));
    }

    public function approve(Request $request, NewsItem $newsItem): JsonResponse
    {
        $newsItem->reviewed_by = $request->input('by', 'Reviewer');
        $newsItem->save();
        return $this->transition($newsItem, 'Approved', 'approved', $request->input('by', 'Reviewer'));
    }

    public function publish(Request $request, NewsItem $newsItem): JsonResponse
    {
        $newsItem->approved_by = $request->input('by', 'Approver');
        $newsItem->save();
        return $this->transition($newsItem, 'Published', 'published', $request->input('by', 'Approver'));
    }

    public function archive(Request $request, NewsItem $newsItem): JsonResponse
    {
        return $this->transition($newsItem, 'Archived', 'archived', $request->input('by', 'Admin'));
    }

    // ─── Private helpers ────────────────────────────────────────

    private function transition(NewsItem $item, string $status, string $action, string $by): JsonResponse
    {
        $old = $item->status;
        $item->update(['status' => $status]);
        $this->log($item->id, $action, ['status' => $old], ['status' => $status], $by);
        return response()->json($item->fresh());
    }

    private function log(int $itemId, string $action, ?array $old, ?array $new, string $byName): void
    {
        AuditLog::create([
            'user_id' => null,
            'user_name' => $byName,
            'news_item_id' => $itemId,
            'action' => $action,
            'old_values' => $old,
            'new_values' => $new,
        ]);
    }
}
