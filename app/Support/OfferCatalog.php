<?php

namespace App\Support;

use App\Models\StudioOffer;

class OfferCatalog
{
    public static function pages(): array
    {
        return StudioOffer::query()->where('is_published', true)->has('tiers')->with('tiers')
            ->orderBy('sort_order')->orderBy('id')->get()->mapWithKeys(fn ($offer) => [
                $offer->slug => $offer->attributesToArray() + [
                    'packages' => $offer->tiers->pluck('booking_key')->all(),
                    'tiers' => $offer->tiers->keyBy('booking_key')->toArray(),
                    'media_items' => $offer->mediaItems(),
                    'media_url' => $offer->mediaUrl(),
                    'poster_url' => $offer->posterUrl(),
                ],
            ])->all();
    }

    public static function packages(): array
    {
        return array_replace([], ...array_column(self::pages(), 'tiers'));
    }

    public static function name(array $package): string
    {
        return $package['name'] . (isset($package['format']) ? ', ' . $package['format'] : '');
    }

    public static function price(array $package): string
    {
        if (filled($package['price_label'] ?? null)) {
            return (string) $package['price_label'];
        }

        if (isset($package['monthly'])) {
            return '$' . number_format($package['price']) . ' setup + $' . number_format($package['monthly']) . '/month';
        }

        return (! empty($package['from']) ? 'from ' : '') . '$' . number_format($package['price']);
    }
}
