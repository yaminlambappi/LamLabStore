@extends('storefront.layouts.app')

@section('tone', 'ink')
@section('room', 'journal')

@section('content')
    <x-storefront.page-header
        title="Studio journal"
        eyebrow="Insights"
        scene="signal"
        place="0 0 1 0"
        place-sm="0 0 1 0"
        turn="0 0 0 0"
        shape="11 0.07 1.5 0"
        tone="1 0.45"
        plate="01"
        :plate-lines="['Research notes', 'Practical engineering writing']"
        :seo="$seo">
        Guides, release notes and practical articles from the studio.
    </x-storefront.page-header>

    <section class="scene journal-room" data-palette="paper" data-scene="signal" data-scene-place="0 0 1 0" data-scene-shape="8 0.04 1.1 0" data-scene-tone="0.55 0" aria-label="Journal index">
        <div class="container-page">
            <form class="journal-search" role="search" method="GET" action="{{ route('storefront.blog.index') }}">
                <label for="writing-search" class="eyebrow">Search the journal</label>
                <div class="journal-search-row">
                    <input class="input" type="search" id="writing-search" name="q" value="{{ $search }}" maxlength="150">
                    <button class="transmit" type="submit"><span>Search</span><i aria-hidden="true"></i></button>
                </div>
            </form>

            @if ($posts->isNotEmpty())
                <div class="journal-index">
                    @foreach ($posts as $post)
                        <x-storefront.post-card :post="$post" />
                    @endforeach
                </div>
                @include('storefront.partials.pagination', ['paginator' => $posts])
            @elseif ($search !== '')
                <x-storefront.empty-state icon="search" :title="'No articles matched “'.$search.'”.'">
                    <a class="text-link" href="{{ route('storefront.blog.index') }}">Show all articles</a>
                </x-storefront.empty-state>
            @else
                <x-storefront.empty-state icon="book" title="No articles yet" body="We're writing our first guides.">
                    <a href="{{ route('storefront.services.index') }}" class="transmit"><span>View services</span><i aria-hidden="true"></i></a>
                </x-storefront.empty-state>
            @endif
        </div>
    </section>
@endsection
