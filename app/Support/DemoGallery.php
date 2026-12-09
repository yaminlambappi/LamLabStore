<?php

namespace App\Support;

class DemoGallery
{
    public const CATEGORIES = ['Promo video', 'Chatbot', 'Web'];

    public static function clips(): array
    {
        return array_values(array_filter(config('demos', []), fn (array $clip) => self::exists($clip['video'])
            && self::exists($clip['poster'])
            && (! isset($clip['captions']) || self::exists($clip['captions']))));
    }

    private static function exists(string $file): bool
    {
        return $file === basename($file) && is_file(public_path('demos/' . $file));
    }
}
