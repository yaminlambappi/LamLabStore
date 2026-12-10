<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class StudioOffer extends Model
{
    protected $fillable = ['slug', 'title', 'summary', 'audience', 'exclusions', 'features', 'steps', 'faqs', 'demo_category', 'artwork', 'media_path', 'media_type', 'media_alt', 'show_in_gallery', 'clip_duration', 'orientation', 'is_published', 'sort_order', 'problem', 'stakes', 'outcome', 'redirect_to', 'managed_by', 'content_hash'];

    protected function casts(): array
    {
        return ['features' => 'array', 'steps' => 'array', 'faqs' => 'array', 'is_published' => 'boolean', 'show_in_gallery' => 'boolean'];
    }

    public function tiers(): HasMany
    {
        return $this->hasMany(OfferTier::class)->orderBy('sort_order')->orderBy('id');
    }

    public function mediaUrl(): string
    {
        return $this->media_path ? Storage::disk('public')->url($this->media_path) : asset('img/studies/' . $this->artwork);
    }

    public const ARTWORK = ['offer-film.svg' => 'Film strip', 'offer-dialogue.svg' => 'Conversation', 'offer-page.svg' => 'Responsive page', 'offer-system.svg' => 'System diagram', 'harmonic-knot.webp' => 'Harmonic knot', 'phase-fold.webp' => 'Phase fold', 'standing-wave.webp' => 'Standing wave', 'quire-opened.svg' => 'Open folio'];
}
