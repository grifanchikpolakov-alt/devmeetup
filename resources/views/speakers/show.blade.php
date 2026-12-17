<x-layouts.app :title="$speaker->name" :description="trim($speaker->position.' · '.$speaker->company.'. '.$speaker->bio)" :image="$speaker->photo_url">
    <section class="border-b border-line/60 bg-mist">
        <div class="container-page flex flex-col gap-8 py-14 sm:flex-row sm:items-center sm:py-16">
            <x-avatar :src="$speaker->photo_url" :initials="$speaker->initials" :alt="$speaker->name" size="size-36" class="text-[36px]!" />
            <div>
                <p class="eyebrow">Спикер</p>
                <h1 class="mt-3 text-[34px] font-normal leading-[1.1] tracking-[-0.02em] sm:text-[44px]">{{ $speaker->name }}</h1>
                <p class="mt-3 text-[14px] text-muted">
                    {{ $speaker->position }}@if ($speaker->company) · <span class="font-semibold text-ink">{{ $speaker->company }}</span>@endif
                </p>
                <div class="mt-4 flex flex-wrap items-center gap-3">
                    <x-track-badge :track="$speaker->track" />
                    @foreach ($speaker->links ?? [] as $link)
                        @if (! empty($link['url']) && \Illuminate\Support\Str::startsWith($link['url'], ['http://', 'https://']))
                            <a href="{{ $link['url'] }}" target="_blank" rel="noopener nofollow" class="link-arrow text-[12px]">{{ $link['label'] ?? $link['url'] }}</a>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section class="py-14 sm:py-16">
        <div class="container-page grid gap-12 lg:grid-cols-[1fr_1.4fr]">
            <div>
                <h2 class="text-[20px] font-normal">О спикере</h2>
                <p class="mt-4 text-[14px] leading-[1.7] text-muted">{{ $speaker->bio ?: 'Информация о спикере скоро появится.' }}</p>
            </div>

            <div>
                <h2 class="text-[20px] font-normal">Доклады</h2>
                <div class="card mt-4 overflow-hidden">
                    @forelse ($speaker->talks as $talk)
                        <div class="flex flex-col gap-3 border-b border-line px-5 py-5 last:border-b-0 sm:flex-row sm:items-center sm:justify-between">
                            <div class="min-w-0">
                                <x-track-badge :track="$talk->track" />
                                <p class="mt-2 text-[15px] font-medium">{{ $talk->title }}</p>
                                <p class="mt-1 text-[12px] text-muted">
                                    <a href="{{ route('events.show', $talk->event) }}" class="hover:text-brand">{{ $talk->event->full_title }}</a>
                                    · {{ $talk->starts_at->translatedFormat('j F Y') }}
                                </p>
                            </div>
                            @if ($talk->video)
                                <button type="button" x-data @click="$dispatch('play-video', @js($talk->video->playerPayload()))" class="btn-outline h-9 shrink-0 px-4 text-[12px]">
                                    <x-dm-icon name="play" class="size-3.5" /> Смотреть запись
                                </button>
                            @endif
                        </div>
                    @empty
                        <p class="px-5 py-8 text-center text-[13px] text-muted">Докладов пока нет.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </section>
</x-layouts.app>
