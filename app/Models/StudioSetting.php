<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudioSetting extends Model
{
    protected $fillable = [
        'page_copy', 'hero_eyebrow', 'hero_title', 'hero_body', 'intro', 'why_items', 'process_steps',
        'cta_title', 'cta_body', 'cta_label',
        'show_services', 'show_projects', 'show_skills', 'show_founder', 'show_insights', 'show_products', 'show_testimonials',
        'seo_title', 'seo_description',
    ];

    protected function casts(): array
    {
        return [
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

    public static function publicCopy(): array
    {
        return array_replace(config('studio_stories'), static::query()->first()?->page_copy ?? []);
    }

    public static function current(): self
    {
        return static::query()->firstOrFail();
    }
}
