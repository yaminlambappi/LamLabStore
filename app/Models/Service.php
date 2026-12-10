<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Service extends Model
{
    protected $fillable = [
        'service_category_id', 'name', 'slug', 'summary', 'body', 'features', 'pricing_note', 'faqs',
        'image_path', 'is_published', 'sort_order', 'seo_title', 'seo_description',
        'tagline', 'problem', 'stakes', 'outcome', 'deliverables', 'process_steps', 'timeline', 'who_its_for',
        'starting_price', 'currency', 'price_bdt', 'billing_type', 'monthly_price', 'price_note', 'is_price_public',
        'cta_label', 'cta_url', 'icon', 'is_featured', 'demo_url', 'redirect_to', 'managed_by', 'content_hash',
    ];

    protected function casts(): array
    {
        return [
            'features' => 'array',
            'faqs' => 'array',
            'deliverables' => 'array',
            'process_steps' => 'array',
            'is_published' => 'boolean',
            'is_price_public' => 'boolean',
            'is_featured' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ServiceCategory::class, 'service_category_id');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function url(): string
    {
        return route('storefront.services.show', $this->slug);
    }

    public function imageUrl(): ?string
    {
        return $this->image_path ? Storage::disk('public')->url($this->image_path) : null;
    }
}
