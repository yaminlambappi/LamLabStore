<?php

namespace App\Support;

use App\Models\StudioOffer;
use Illuminate\Support\Facades\Storage;

class DemoGallery
{
    public const CATEGORIES = ['Promo video', 'Chatbot', 'Web'];

    public static function clips(): array
    {
        $clips = array_values(array_filter(config('demos', []), fn (array $clip) => self::exists($clip['video'])
            && self::exists($clip['poster'])
            && (! isset($clip['captions']) || self::exists($clip['captions']))));
        $disk = Storage::disk('public');
        $offers = StudioOffer::query()->where('is_published', true)->where('show_in_gallery', true)
            ->where('media_type', 'video/mp4')->orderBy('sort_order')->orderBy('id')->get();
        foreach ($offers as $offer) {
            if ($offer->media_path && $disk->exists($offer->media_path)) {
                $clips[] = [
                    'title' => $offer->title, 'description' => $offer->media_alt ?: $offer->summary,
                    'category' => $offer->demo_category, 'offer' => $offer->slug,
                    'duration' => $offer->clip_duration, 'orientation' => $offer->orientation,
                    'video_url' => $offer->mediaUrl(), 'poster_url' => asset('img/studies/' . $offer->artwork),
                ];
            }
        }

        return $clips;
    }

    private static function exists(string $file): bool
    {
        return $file === basename($file) && is_file(public_path('demos/' . $file));
    }
}
