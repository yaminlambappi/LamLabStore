@props(['markdown'])
@php($reading = \App\Support\Markdown::indexed($markdown))
<div class="container-page reading-layout py-12">
    @if (count($reading['headings']) >= 2)
        <nav aria-label="On this page" class="reading-index">
            <p class="caption">On this page</p>
            <ul>
                @foreach ($reading['headings'] as $id => $label)
                    <li><a href="#{{ $id }}">{{ $label }}</a></li>
                @endforeach
            </ul>
        </nav>
    @endif
    <div>
        <div class="prose-lamlab" data-reading-body>{{ $reading['html'] }}</div>
        {{ $slot }}
    </div>
</div>
