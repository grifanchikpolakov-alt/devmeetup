{{-- Разметка schema.org/Event для поисковиков --}}
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'Event',
    'name' => $event->full_title,
    'description' => $event->excerpt,
    'startDate' => $event->starts_at->toIso8601String(),
    'endDate' => ($event->ends_at ?? $event->starts_at->copy()->addHours(3))->toIso8601String(),
    'eventStatus' => 'https://schema.org/EventScheduled',
    'eventAttendanceMode' => 'https://schema.org/OfflineEventAttendanceMode',
    'location' => [
        '@type' => 'Place',
        'name' => $event->venue ?: $event->city,
        'address' => $event->address ?: $event->city,
    ],
    'image' => $event->poster_url ? [$event->poster_url] : [],
    'organizer' => ['@type' => 'Organization', 'name' => 'ДевМитап', 'url' => url('/')],
    'offers' => [
        '@type' => 'Offer',
        'price' => 0,
        'priceCurrency' => 'RUB',
        'availability' => $event->isFull() ? 'https://schema.org/SoldOut' : 'https://schema.org/InStock',
        'url' => route('events.show', $event),
    ],
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}
</script>
