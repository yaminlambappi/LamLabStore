<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class StudioSetting extends Model
{
    public const KNOWLEDGE_FIELDS = [
        'business' => 'Business, ideal clients and industries',
        'solutions' => 'Solutions, use cases and examples',
        'qualification' => 'Discovery questions and package fit',
        'delivery' => 'Delivery process, policies and limitations',
        'handoff' => 'When and how to involve the studio',
    ];

    protected $fillable = [
        'assistant_knowledge', 'hero_video_path', 'page_copy', 'hero_eyebrow', 'hero_title', 'hero_body', 'intro', 'why_items', 'process_steps',
        'cta_title', 'cta_body', 'cta_label',
        'show_services', 'show_projects', 'show_skills', 'show_founder', 'show_insights', 'show_products', 'show_testimonials',
        'seo_title', 'seo_description',
        'founding_spots_remaining', 'content_version', 'managed_by', 'content_hash',
    ];

    protected function casts(): array
    {
        return [
            'assistant_knowledge' => 'array',
            'page_copy' => 'array',
            'why_items' => 'array',
            'process_steps' => 'array',
            'show_services' => 'boolean',
            'show_projects' => 'boolean',
            'show_skills' => 'boolean',
            'show_founder' => 'boolean',
            'show_insights' => 'boolean',
            'show_products' => 'boolean',
            'show_testimonials' => 'boolean',
        ];
    }

    public function heroVideoUrl(): string
    {
        return $this->hero_video_path
            ? Storage::disk('public')->url($this->hero_video_path)
            : asset('video/intelligence-engineered.mp4');
    }

    public static function publicCopy(): array
    {
        return array_replace(config('studio_stories'), static::query()->first()?->page_copy ?? []);
    }

    public static function current(): self
    {
        return static::query()->firstOrFail();
    }
}
