<?php

namespace App\Support;

class OfferCatalog
{
    public static function name(array $package): string
    {
        return $package['name'] . (isset($package['format']) ? ', ' . $package['format'] : '');
    }

    public static function price(array $package): string
    {
        if (isset($package['monthly'])) {
            return '$' . number_format($package['price']) . ' setup + $' . number_format($package['monthly']) . '/month';
        }

        return (! empty($package['from']) ? 'from ' : '') . '$' . number_format($package['price']);
    }
}
