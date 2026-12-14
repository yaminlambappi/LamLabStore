<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\StudioSetting;
use App\Support\DemoGallery;
use App\Support\Seo;
use Illuminate\View\View;

class DemoController extends Controller
{
    public function __invoke(\Illuminate\Http\Request $request): View
    {
        $clips = DemoGallery::clips();
        $categories = array_values(array_unique(array_column($clips, 'category')));
        $requested = $request->query('category');
        $category = is_string($requested) && $requested !== '' ? $requested : null;
        $filtered = $category ? array_filter($clips, fn ($clip) => $clip['category'] === $category) : $clips;
        $copy = StudioSetting::publicCopy();
        $seo = Seo::make($copy['demos_title'], $copy['demos_seo_description'])
            ->canonical(route('storefront.demos'))
            ->noindex($clips === []);

        return view('storefront.demos.index', compact('clips', 'filtered', 'category', 'categories', 'seo'));
    }
}
