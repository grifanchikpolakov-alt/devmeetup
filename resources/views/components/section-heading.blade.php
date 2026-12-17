@props([
    'eyebrow' => null,
    'title',
    'subtitle' => null,
    'dark' => false,
    'as' => 'h2',
])

<div {{ $attributes->class('flex flex-col gap-6 md:flex-row md:items-end md:justify-between') }}>
    <div class="max-w-[720px]">
        @if ($eyebrow)
            <p @class(['eyebrow', 'text-brand-sky!' => $dark])>{{ $eyebrow }}</p>
        @endif
        <{{ $as }} @class(['mt-3', $as === 'h1' ? 'h-display text-[36px]! sm:text-[44px]!' : 'h-section', 'text-white' => $dark])>{{ $title }}</{{ $as }}>
        @if ($subtitle)
            <p @class(['mt-3 text-[14px] leading-[1.6]', 'text-slate-400' => $dark, 'text-muted' => ! $dark])>{{ $subtitle }}</p>
        @endif
    </div>

    @if ($slot->isNotEmpty())
        <div class="shrink-0">{{ $slot }}</div>
    @endif
</div>
