<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Support\DemoGallery;
use App\Support\Seo;
use Illuminate\View\View;

class DemoController extends Controller
{
    public function __invoke(): View
    {
        $clips = DemoGallery::clips();
        $seo = Seo::make('Sample work', 'Watch short sample videos from LamLab.')
            ->canonical(route('storefront.demos'))
            ->noindex($clips === []);

        return view('storefront.demos.index', compact('clips', 'seo'));
    }
}
