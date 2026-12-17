@props(['speaker'])

@php($talk = $speaker->latestTalk())

<article {{ $attributes->class('card group relative flex flex-col p-6 transition hover:-translate-y-0.5 hover:shadow-[0_12px_32px_-12px_rgba(15,23,42,0.18)]') }}>
    <div class="flex items-start justify-between gap-3">
        <x-avatar :src="$speaker->photo_url" :initials="$speaker->initials" :alt="$speaker->name" />
        <x-track-badge :track="$speaker->track ?? $talk?->track" />
    </div>

    <h3 class="mt-6 text-[17px] font-medium tracking-[-0.01em]">
        <a href="{{ route('speakers.show', $speaker) }}" class="after:absolute after:inset-0 focus-visible:outline-none">{{ $speaker->name }}</a>
    </h3>
    <p class="mt-1.5 text-[12px] text-muted">
        {{ $speaker->position }}@if ($speaker->company) · <span class="font-semibold text-ink">{{ $speaker->company }}</span>@endif
    </p>

    @if ($talk)
        <p class="mt-5 border-t border-line pt-4 text-[12px] text-ink">{{ $talk->title }}</p>
    @endif
</article>
