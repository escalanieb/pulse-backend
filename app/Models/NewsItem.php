<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class NewsItem extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'outlet_name', 'platform', 'source_type',
        'region', 'region_code', 'province', 'province_code', 'city', 'city_code',
        'title', 'author', 'url', 'published_at', 'encoded_at',
        'topic', 'sentiment',
        'summary', 'public_reaction_summary', 'key_narratives',
        'regional_observation', 'analyst_notes', 'recommended_response',
        'reactions_like', 'reactions_love', 'reactions_haha', 'reactions_wow', 'reactions_angry',
        'comments', 'shares', 'views', 'engagement_checked_at',
        'status', 'encoded_by', 'reviewed_by', 'approved_by', 'user_id',
    ];

    protected $casts = [
        'key_narratives' => 'array',
        'published_at' => 'date',
        'encoded_at' => 'date',
        'engagement_checked_at' => 'date',
    ];

    // Scopes
    public function scopePublished($query)
    {
        return $query->where('status', 'Published');
    }

    public function scopeByRegion($query, $region)
    {
        return $query->where('region', $region);
    }

    public function scopeByTopic($query, $topic)
    {
        return $query->where('topic', $topic);
    }

    public function scopeBySentiment($query, $sentiment)
    {
        return $query->where('sentiment', $sentiment);
    }

    // Relationships
    public function auditLogs()
    {
        return $this->hasMany(AuditLog::class);
    }
}
