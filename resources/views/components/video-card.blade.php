@props(['video', 'dark' => false])

@php($talk = $video->talk)

<article {{ $attributes->class([
    'group overflow-hidden rounded-[16px] bg-white transition hover:-translate-y-0.5',
    'border border-white/10' => $dark,
    'border border-line shadow-[var(--shadow-card)] hover:shadow-[0_12px_32px_-12px_rgba(15,23,42,0.2)]' => ! $dark,
]) }}>
    <button type="button"
            class="relative block aspect-[16/9] w-full overflow-hidden bg-night-2 text-left focus-visible:outline-2 focus-visible:outline-offset-[-4px] focus-visible:outline-brand"
            x-data
            @click="$dispatch('play-video', @js($video->playerPayload()))"
            aria-label="Смотреть запись: {{ $video->display_title }}">
        @if ($video->thumbnail_url)
            <img src="{{ $video->thumbnail_url }}" alt="" loading="lazy" class="size-full object-cover transition duration-500 group-hover:scale-[1.03]">
        @else
            <span class="absolute inset-0 bg-[radial-gradient(100%_80%_at_80%_0%,#1E3A8A_0%,transparent_60%),linear-gradient(180deg,#111A2E,#0B1220)]"></span>
        @endif
        <span class="absolute inset-0 bg-gradient-to-t from-night/80 via-transparent to-night/10"></span>

        <span class="absolute left-3 top-3 grid size-7 place-items-center rounded-md bg-night/70 text-[9px] font-bold text-white backdrop-blur">ДМ</span>

        <span class="absolute left-1/2 top-1/2 grid size-12 -translate-x-1/2 -translate-y-1/2 place-items-center rounded-full bg-white text-ink shadow-lg transition group-hover:scale-110">
            <x-dm-icon name="play" class="ml-0.5 size-5" />
        </span>

        <span class="absolute bottom-3 left-3 text-[11px] font-semibold text-white">{{ $talk?->event?->title }}</span>
        @if ($video->duration_label)
            <span class="absolute bottom-3 right-3 rounded bg-night/70 px-1.5 py-0.5 text-[10px] font-medium text-white">{{ $video->duration_label }}</span>
        @endif
    </button>

    <div class="p-5">
        <x-track-badge :track="$talk?->track" />
        <h3 class="mt-3 text-[15px] font-medium leading-[1.35] text-ink">{{ $video->display_title }}</h3>
        <p class="mt-2 text-[11px] text-muted">
            {{ $talk?->speakerNames() }}@if ($talk?->event) · {{ $talk->event->title }}@endif
        </p>
    </div>
</article>
