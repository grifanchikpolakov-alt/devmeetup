@props(['event', 'size' => 'lg', 'tracks' => null])

{{-- Афиша митапа: тёмная карточка с фото зала (poster) и датой --}}
@php
    $tracks ??= $event->talks->pluck('track')->filter()->unique('id')->sortBy('sort');
    $big = $size === 'lg';
@endphp

<div {{ $attributes->class([
    'relative isolate overflow-hidden rounded-[16px] border border-white/10 bg-night-2 text-white',
    'shadow-[0_24px_60px_-20px_rgba(37,99,235,0.35)]' => $big,
]) }}>
    @if ($event->poster_url)
        <img src="{{ $event->poster_url }}" alt="" class="absolute inset-0 -z-10 size-full object-cover opacity-45" loading="lazy">
    @else
        <div class="absolute inset-0 -z-10 bg-[radial-gradient(120%_80%_at_85%_10%,#1E3A8A_0%,transparent_55%),radial-gradient(90%_70%_at_10%_100%,#0F766E33_0%,transparent_60%)]"></div>
    @endif
    <div class="absolute inset-0 -z-10 bg-gradient-to-b from-night/30 via-night/40 to-night/85"></div>

    <div @class(['flex h-full flex-col', 'p-6 sm:p-7' => $big, 'p-5' => ! $big])>
        <div class="flex items-center justify-between text-[10px] font-semibold uppercase tracking-[0.14em] text-slate-300">
            <span>{{ $site['site_name'] ?? 'ДевМитап' }}</span>
            <span>{{ $event->city }}</span>
        </div>

        <div @class(['flex items-center gap-3', 'mt-10' => $big, 'mt-8' => ! $big])>
            <span @class(['font-semibold leading-none tracking-[-0.03em]', 'text-[64px]' => $big, 'text-[52px]' => ! $big])>{{ $event->starts_at->format('j') }}</span>
            <span class="text-[11px] font-semibold uppercase leading-[1.3] tracking-[0.08em] text-brand-sky">
                {{ \Illuminate\Support\Str::after($event->starts_at->translatedFormat('j F'), ' ') }}<br>
                <span class="text-slate-300">{{ $event->starts_at->format('Y') }}</span>
            </span>
        </div>

        <p @class(['mt-4 font-semibold leading-[1.05] tracking-[-0.02em]', 'text-[30px]' => $big, 'text-[24px]' => ! $big])>
            {{ $event->title }}
            @if ($event->subtitle)
                <span class="block text-brand-sky">{{ $event->subtitle }}</span>
            @endif
        </p>

        @if ($big && $tracks->isNotEmpty())
            <div class="mt-auto flex flex-wrap gap-x-8 gap-y-2 pt-14 text-[10px] font-semibold uppercase tracking-[0.14em] text-slate-300">
                @foreach ($tracks as $track)
                    <span>{{ $track->name }}</span>
                @endforeach
            </div>
        @elseif (! $big && $tracks->isNotEmpty())
            <div class="mt-auto flex flex-wrap gap-x-6 gap-y-2 pt-10 text-[10px] font-semibold uppercase tracking-[0.14em] text-slate-300">
                @foreach ($tracks as $track)
                    <span>{{ $track->name }}</span>
                @endforeach
            </div>
        @endif
    </div>
</div>
