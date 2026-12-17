@props(['src' => null, 'initials' => '', 'alt' => '', 'size' => 'size-24'])

@if ($src)
    <img src="{{ $src }}" alt="{{ $alt }}" loading="lazy" {{ $attributes->class([$size, 'shrink-0 rounded-[12px] object-cover bg-mist']) }}>
@else
    <span {{ $attributes->class([$size, 'grid shrink-0 place-items-center rounded-[12px] bg-gradient-to-br from-slate-200 to-slate-300 text-[22px] font-semibold text-slate-600']) }} role="img" aria-label="{{ $alt }}">
        {{ $initials }}
    </span>
@endif
