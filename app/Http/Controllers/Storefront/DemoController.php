<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Support\DemoGallery;
use App\Support\Seo;
use Illuminate\View\View;

class DemoController extends Controller
{
    public function __invoke(\Illuminate\Http\Request $request): View
    {
        $clips = DemoGallery::clips();
        $category = $request->query('category');
        $category = in_array($category, DemoGallery::CATEGORIES, true) ? $category : null;
        $filtered = $category ? array_filter($clips, fn ($clip) => ($clip['category'] ?? 'Web') === $category) : $clips;
        $seo = Seo::make('Sample work', 'Watch short sample videos from LamLab.')
            ->canonical(route('storefront.demos'))
            ->noindex($clips === []);

        return view('storefront.demos.index', compact('clips', 'filtered', 'category', 'seo'));
    }
}
