@props(['items', 'columns' => 1])
<ul {{ $attributes->class(['grid gap-3', 'sm:grid-cols-2' => $columns > 1]) }}>
    @foreach ($items as $item)
        <li class="flex gap-3 text-[15px] leading-6 text-zinc-700">
            <svg class="mt-1 h-4 w-4 shrink-0 text-brand-600" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M16.7 5.3a1 1 0 010 1.4l-8 8a1 1 0 01-1.4 0l-4-4a1 1 0 011.4-1.4L8 12.58l7.3-7.3a1 1 0 011.4 0z" clip-rule="evenodd"/></svg>
            <span>{{ $item }}</span>
        </li>
    @endforeach
</ul>
