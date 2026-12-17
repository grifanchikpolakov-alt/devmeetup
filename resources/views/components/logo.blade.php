@props(['tagline' => true])

<a href="{{ route('home') }}" {{ $attributes->merge(['class' => 'group inline-flex items-center gap-3 text-white']) }} aria-label="{{ $site['site_name'] ?? 'ДевМитап' }} — на главную">
    <svg class="size-9 shrink-0" viewBox="0 0 36 36" fill="none" aria-hidden="true">
        <g fill="currentColor">
            <rect x="15" y="2" width="6" height="12" rx="3"/>
            <rect x="15" y="22" width="6" height="12" rx="3"/>
            <rect x="2" y="15" width="12" height="6" rx="3"/>
            <rect x="22" y="15" width="12" height="6" rx="3"/>
            <rect x="5.5" y="5.5" width="6" height="10" rx="3" transform="rotate(-45 8.5 10.5)"/>
            <rect x="24.5" y="20.5" width="6" height="10" rx="3" transform="rotate(-45 27.5 25.5)"/>
            <rect x="20.5" y="5.5" width="10" height="6" rx="3" transform="rotate(-45 25.5 8.5)"/>
            <rect x="5.5" y="24.5" width="10" height="6" rx="3" transform="rotate(-45 10.5 27.5)"/>
        </g>
    </svg>
    <span class="flex flex-col leading-none">
        <span class="text-[15px] font-semibold tracking-[-0.01em]">{{ $site['site_name'] ?? 'ДевМитап' }}</span>
        @if ($tagline)
            <span class="mt-1 text-[10px] text-slate-400">{{ $site['site_tagline'] ?? '' }}</span>
        @endif
    </span>
</a>
