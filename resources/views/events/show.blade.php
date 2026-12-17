<x-layouts.app :title="$event->full_title" :description="$event->excerpt" :image="$event->poster_url">
    <x-slot:head>
        @include('partials.event-jsonld', ['event' => $event])
    </x-slot:head>

    @php($left = $event->seatsLeft())

    {{-- Шапка митапа --}}
    <section class="border-b border-line/60 bg-mist">
        <div class="container-page grid items-center gap-10 py-14 lg:grid-cols-[400px_1fr] lg:gap-14 lg:py-16">
            <x-event-poster :event="$event" size="sm" class="min-h-[300px]" />

            <div>
                <p class="eyebrow">{{ $event->isPast() ? 'Прошедшая встреча' : 'Ближайшая встреча' }}</p>
                <h1 class="mt-3 text-[34px] font-normal leading-[1.1] tracking-[-0.02em] sm:text-[44px]">{{ $event->full_title }}</h1>
                @if ($event->excerpt)
                    <p class="mt-4 max-w-[620px] text-[15px] leading-[1.6] text-muted">{{ $event->excerpt }}</p>
                @endif

                <dl class="mt-7 grid gap-5 sm:grid-cols-3">
                    <div class="flex items-start gap-3">
                        <x-dm-icon name="calendar" class="mt-0.5 size-5 text-brand" />
                        <div>
                            <dt class="text-[11px] text-muted">Дата и время</dt>
                            <dd class="mt-0.5 text-[13px] font-semibold">{{ $event->dateLabel(false) }}</dd>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <x-dm-icon name="map-pin" class="mt-0.5 size-5 text-brand" />
                        <div>
                            <dt class="text-[11px] text-muted">Место</dt>
                            <dd class="mt-0.5 text-[13px] font-semibold">{{ $event->location }}</dd>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <x-dm-icon name="users" class="mt-0.5 size-5 text-brand" />
                        <div>
                            <dt class="text-[11px] text-muted">Свободно</dt>
                            <dd class="mt-0.5 text-[13px] font-semibold">{{ $left }} {{ \App\Support\Plural::ru('место|места|мест', $left) }} из {{ $event->capacity }}</dd>
                        </div>
                    </div>
                </dl>

                @if ($event->acceptsRegistrations())
                    <a href="{{ route('registration.create', $event) }}" class="btn-primary mt-8">
                        {{ $left > 0 ? 'Зарегистрироваться' : 'Встать в лист ожидания' }}
                        <x-dm-icon name="arrow-right" />
                    </a>
                @elseif ($event->isPast())
                    <a href="{{ route('archive') }}" class="btn-outline mt-8">Смотреть записи <x-dm-icon name="arrow-right" /></a>
                @endif
            </div>
        </div>
    </section>

    {{-- Программа --}}
    <section class="py-16 sm:py-20">
        <div class="container-page">
            <livewire:program-schedule :event="$event" :show-seats="! $event->isPast()" />

            @if ($event->description)
                <div class="prose-sm mt-12 max-w-[760px] space-y-3 text-[14px] leading-[1.7] text-muted [&_a]:text-brand [&_h2]:text-[20px] [&_h2]:text-ink [&_strong]:text-ink">
                    {!! $event->descriptionHtml() !!}
                </div>
            @endif
        </div>
    </section>

    {{-- Спикеры этого митапа --}}
    @if ($speakers->isNotEmpty())
        <section class="bg-mist py-16 sm:py-20">
            <div class="container-page">
                <x-section-heading eyebrow="На сцене" title="Спикеры этого митапа" />
                <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($speakers as $speaker)
                        <x-speaker-card :speaker="$speaker" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</x-layouts.app>
