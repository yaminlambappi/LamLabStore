@extends('layouts.base')
@section('title', $offer->exists ? 'Edit offer' : 'Add offer')
@section('content')
<div class="card"><div class="card-body">
    <a href="{{ route('offers.index') }}">All offers</a>
    <h1 class="my-4">{{ $offer->exists ? 'Edit offer' : 'Add offer' }}</h1>
    @if(session('status'))<p role="status">{{ session('status') }}</p>@endif
    @if($errors->any())<ul role="alert">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>@endif
    <form method="post" enctype="multipart/form-data" action="{{ $offer->exists ? route('offers.update',$offer) : route('offers.store') }}">
        @csrf @if($offer->exists) @method('PUT') @endif
        @foreach(['title'=>'Outcome headline','slug'=>'Public URL slug','summary'=>'Offer story','audience'=>'Who it helps','exclusions'=>'Outside the scope'] as $key=>$label)
            <label class="d-block mb-4">{{ $label }}<input class="form-control" name="{{ $key }}" value="{{ old($key,$offer->$key) }}" @readonly($key === 'slug' && $offer->exists) required></label>
        @endforeach
        <label class="d-block mb-4">Deliverables, one per line<textarea class="form-control" name="features" required>{{ old('features',implode("\n",$offer->features ?? [])) }}</textarea></label>
        <div class="mb-4">
            <label class="form-label" for="demo_category">Sample category</label>
            <select class="form-select select2" id="demo_category" name="demo_category">@foreach(\App\Support\DemoGallery::CATEGORIES as $category)<option @selected(old('demo_category',$offer->demo_category)===$category)>{{ $category }}</option>@endforeach</select>
        </div>
        <div class="mb-4">
            <label class="form-label" for="artwork">Default artwork</label>
            <select class="form-select select2" id="artwork" name="artwork">@foreach(\App\Models\StudioOffer::ARTWORK as $file=>$label)<option value="{{ $file }}" @selected(old('artwork',$offer->artwork)===$file)>{{ $label }}</option>@endforeach</select>
        </div>
        @if($offer->exists)<div class="offer-admin-media-preview mb-4">@include('storefront.offers.media',['offer'=>['media_url'=>$offer->mediaUrl(),'media_type'=>$offer->media_type,'media_alt'=>$offer->media_alt,'title'=>$offer->title]])</div>@endif
        <label class="d-block mb-4">Cover image or video (JPG, PNG, WebP, MP4 or WebM, up to 100 MB)<input class="form-control" type="file" accept="image/jpeg,image/png,image/webp,video/mp4,video/webm" name="media"></label>
        <label class="d-block mb-4">Media description<input class="form-control" name="media_alt" value="{{ old('media_alt',$offer->media_alt) }}"></label>
        @if($offer->media_path)<label class="d-block mb-4"><input type="checkbox" name="remove_media" value="1"> Restore default artwork</label>@endif
        <fieldset class="border rounded p-4 my-4"><legend class="fs-6">Sample work gallery</legend>
            <label class="d-block mb-3"><input type="hidden" name="show_in_gallery" value="0"><input type="checkbox" name="show_in_gallery" value="1" @checked(old('show_in_gallery',$offer->show_in_gallery))> List the uploaded MP4 as sample work</label>
            <label>Clip duration<input class="form-control" name="clip_duration" placeholder="15s" value="{{ old('clip_duration',$offer->clip_duration) }}"></label>
            <label class="form-label" for="orientation">Cover and clip orientation</label>
            <select class="form-select select2" id="orientation" name="orientation">@foreach(['landscape','portrait'] as $orientation)<option @selected(old('orientation',$offer->orientation)===$orientation)>{{ $orientation }}</option>@endforeach</select>
        </fieldset>
        <button class="btn btn-primary mb-4">Save offer and media</button>
        @foreach([
            'tiers'=>['Package',['name'=>'Package name','format'=>'Format (optional)','summary'=>'Outcome','price'=>'Price in USD','monthly'=>'Monthly USD (optional)','from'=>'Starting price','delivery'=>'Delivery time'], $offer->exists ? $offer->tiers->toArray() : [[]]],
            'steps'=>['Step',['title'=>'Title','body'=>'What happens'], $offer->steps ?? [[]]],
            'faqs'=>['Question',['q'=>'Question','a'=>'Answer'], $offer->faqs ?? []],
        ] as $group=>[$label,$fields,$rows])
            <section class="mb-6" data-group>
                <h2>{{ ['tiers'=>'Pricing packages','steps'=>'Process','faqs'=>'Questions'][$group] }}</h2>
                <div data-rows>@foreach(old($group,$rows) as $index=>$row)
                    @include('agency.admin.offers.row')
                @endforeach</div>
                <template>@include('agency.admin.offers.row',['index'=>'__index__','row'=>[]])</template>
                <button type="button" class="btn btn-light-primary" data-add>Add {{ strtolower($label) }}</button>
            </section>
        @endforeach
        <label class="d-block mb-4">Display order<input class="form-control" type="number" min="0" name="sort_order" value="{{ old('sort_order',$offer->sort_order ?? 0) }}"></label>
        <label class="d-block mb-4"><input type="hidden" name="is_published" value="0"><input type="checkbox" name="is_published" value="1" @checked(old('is_published',$offer->is_published))> Published</label>
        <button class="btn btn-primary">Save offer</button>
    </form>
    @if($offer->exists)
        <form method="POST" action="{{ route('offers.destroy', $offer) }}" class="mt-5" onsubmit="return confirm('Delete this offer and its packages? Existing inquiries will be kept.')">
            @csrf @method('DELETE')
            <button class="btn btn-sm btn-light-danger">Delete offer</button>
        </form>
    @endif
</div></div>
<script>
document.querySelectorAll('[data-group]').forEach(group => {
    let next = Math.max(-1, ...Array.from(group.querySelectorAll('[data-row] input[name]'), input => Number(input.name.match(/\[(\d+)\]/)?.[1] ?? -1))) + 1;
    group.addEventListener('click', event => {
        if (event.target.closest('[data-remove]')) event.target.closest('[data-row]').remove();
        if (event.target.closest('[data-add]')) {
            const row = group.querySelector('template').content.cloneNode(true);
            row.querySelectorAll('[name]').forEach(input => input.name = input.name.replace('__index__', next));
            group.querySelector('[data-rows]').append(row);
            next++;
        }
    });
});
</script>
@endsection
