@extends('layouts.base')
@section('title', 'Homepage')
@php $breadcrumb = [['title' => 'Studio'], ['title' => 'Homepage']]; @endphp
@section('content')
    <div class="row"><div class="col-lg-10 offset-lg-1"><x-alert /><div class="card"><div class="card-body">
        <form method="POST" action="{{ route('studio-settings.update') }}">
            @csrf @method('PUT')
            @foreach (['hero_eyebrow' => 'Eyebrow', 'hero_title' => 'Hero title', 'cta_title' => 'CTA title', 'cta_label' => 'CTA button', 'seo_title' => 'SEO title'] as $name => $label)
                <div class="mb-4"><label class="form-label" for="{{ $name }}">{{ $label }}</label>
                    <input class="form-control" id="{{ $name }}" name="{{ $name }}" value="{{ old($name, $studio->$name) }}"></div>
            @endforeach
            @foreach (['hero_body' => 'Hero text', 'intro' => 'Introduction', 'cta_body' => 'CTA text', 'seo_description' => 'SEO description'] as $name => $label)
                <div class="mb-4"><label class="form-label" for="{{ $name }}">{{ $label }}</label>
                    <textarea class="form-control" id="{{ $name }}" name="{{ $name }}" rows="3">{{ old($name, $studio->$name) }}</textarea></div>
            @endforeach
            <h3 class="h5 mt-6">Storefront page stories</h3>
            @foreach(config('studio_stories') as $key => $default)
                <label class="d-block mb-4">{{ ucfirst(str_replace('_',' ',$key)) }}
                    <textarea class="form-control" rows="2" required name="page_copy[{{ $key }}]">{{ old('page_copy.'.$key, $studio->page_copy[$key] ?? $default) }}</textarea>
                </label>
            @endforeach
            <h3 class="h5 mt-6">Why work with LamLab</h3>
            @foreach (array_pad($studio->why_items ?? [], 4, ['title' => '', 'body' => '']) as $i => $item)
                <div class="row mb-3">
                    <div class="col-md-4"><input class="form-control" name="why_title[]" value="{{ $item['title'] ?? '' }}" placeholder="Title"></div>
                    <div class="col-md-8"><input class="form-control" name="why_body[]" value="{{ $item['body'] ?? '' }}" placeholder="Text"></div>
                </div>
            @endforeach
            <h3 class="h5">Process</h3>
            @foreach (array_pad($studio->process_steps ?? [], 4, ['title' => '', 'body' => '']) as $item)
                <div class="row mb-3">
                    <div class="col-md-4"><input class="form-control" name="process_title[]" value="{{ $item['title'] ?? '' }}" placeholder="Step"></div>
                    <div class="col-md-8"><input class="form-control" name="process_body[]" value="{{ $item['body'] ?? '' }}" placeholder="Text"></div>
                </div>
            @endforeach
            <div class="d-flex flex-wrap gap-4 mb-4">
                @foreach (['show_services' => 'Services', 'show_projects' => 'Projects', 'show_skills' => 'Skills', 'show_founder' => 'Founder', 'show_insights' => 'Insights', 'show_products' => 'Products', 'show_testimonials' => 'Testimonials'] as $name => $label)
                    <label class="form-check"><input class="form-check-input" type="checkbox" name="{{ $name }}" value="1" @checked(old($name, $studio->$name))> {{ $label }}</label>
                @endforeach
            </div>
            <button class="btn btn-primary">Save homepage</button>
        </form>
    </div></div></div></div>
@endsection
