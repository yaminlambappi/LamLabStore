@extends('storefront.layouts.app')

@section('tone', 'ink')
@section('room', 'service')

@section('content')
    <x-storefront.page-header title="Sample work" narrow />

    @if ($clips)
        <section class="scene exhibition" data-palette="paper" aria-label="Sample work videos">
            <div class="container-page exhibit-list">
                @foreach ($clips as $clip)
                    <article class="exhibit">
                        <video class="w-full h-auto" width="1280" height="720" controls loading="lazy" preload="none" playsinline
                            poster="{{ asset('demos/' . $clip['poster']) }}" aria-labelledby="sample-{{ $loop->index }}" aria-describedby="sample-description-{{ $loop->index }}">
                            <source src="{{ asset('demos/' . $clip['video']) }}" type="video/mp4">
                            @if (isset($clip['captions']))
                                <track kind="captions" src="{{ asset('demos/' . $clip['captions']) }}" srclang="en" label="English">
                            @endif
                            <a class="text-link" href="{{ asset('demos/' . $clip['video']) }}">Download this sample</a>
                        </video>
                        <div class="journal-body">
                            <p class="eyebrow">Sample work · {{ $clip['duration'] }}</p>
                            <h2 id="sample-{{ $loop->index }}">{{ $clip['title'] }}</h2>
                            <p id="sample-description-{{ $loop->index }}">{{ $clip['description'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    @else
        <div class="container-page journal-room">
            <x-storefront.empty-state icon="layers" title="Sample videos are coming soon">
                <a class="text-link" href="{{ route('storefront.home') }}#offers">Browse offers</a>
            </x-storefront.empty-state>
        </div>
    @endif
@endsection
