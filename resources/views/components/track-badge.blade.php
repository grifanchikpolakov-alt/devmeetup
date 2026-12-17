@props(['track', 'wide' => false])

@if ($track)
    <span {{ $attributes->class(['badge', $track->badgeClasses(), 'self-start md:w-full md:max-w-[148px] md:justify-start' => $wide]) }}>{{ $track->name }}</span>
@endif
