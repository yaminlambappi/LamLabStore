<?php

namespace Database\Seeders;

use App\Models\StudioOffer;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class StudioOfferSeeder extends Seeder
{
    public function run(): void
    {
        $art = array_keys(StudioOffer::ARTWORK);
        $defaults = require __DIR__ . '/data/studio-offers.php';
        DB::transaction(function () use ($defaults, $art) {
            foreach (array_keys($defaults['pages']) as $order => $slug) {
                $page = $defaults['pages'][$slug];
                $offer = StudioOffer::firstOrCreate(['slug' => $slug], Arr::except($page, 'packages') + [
                    'is_published' => true, 'sort_order' => $order, 'artwork' => $art[$order],
                ]);
                if ($offer->wasRecentlyCreated) {
                    foreach ($page['packages'] as $index => $key) {
                        $offer->tiers()->create(Arr::except($defaults['packages'][$key], 'category') + ['booking_key' => $key, 'sort_order' => $index]);
                    }
                }
            }
        });
    }
}
