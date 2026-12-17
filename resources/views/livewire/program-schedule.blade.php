<div>
    <x-section-heading :eyebrow="$eyebrow" :title="$heading" :subtitle="$subtitle">
        {{-- Фильтр по трекам --}}
        <div class="flex flex-wrap gap-2" role="group" aria-label="Фильтр по трекам">
            <button type="button" wire:click="setTrack(null)"
                    @class(['chip bg-white text-ink border border-line', 'chip-active border-ink' => ! $track])
                    aria-pressed="{{ $track ? 'false' : 'true' }}">Все</button>
            @foreach ($this->tracks as $item)
                <button type="button" wire:click="setTrack('{{ $item->slug }}')"
                        @class(['chip', $item->badgeClasses(), 'chip-active' => $track === $item->slug])
                        aria-pressed="{{ $track === $item->slug ? 'true' : 'false' }}">{{ $item->name }}</button>
            @endforeach
        </div>
    </x-section-heading>

    <div class="card mt-10 overflow-hidden" wire:loading.class="opacity-60" wire:target="setTrack">
        {{-- Заголовок таблицы --}}
        <div class="hidden grid-cols-[150px_1fr_220px_150px] items-center border-b border-line px-6 py-4 text-[10px] font-semibold uppercase tracking-[0.12em] text-muted md:grid">
            <span>Время</span>
            <span>Доклад и спикер</span>
            <span>Трек</span>
            <span class="sr-only">Избранное</span>
        </div>

        @forelse ($this->talks as $talk)
            <div wire:key="talk-{{ $talk->id }}"
                 class="grid grid-cols-[72px_1fr] items-center gap-x-4 gap-y-3 border-b border-line px-5 py-5 transition last:border-b-0 hover:bg-canvas md:grid-cols-[150px_1fr_220px_150px] md:gap-0 md:px-6 md:py-6">
                <time datetime="{{ $talk->starts_at->toIso8601String() }}" class="text-[20px] font-semibold tracking-[-0.01em] md:text-[22px]">{{ $talk->timeLabel() }}</time>
                <div class="min-w-0">
                    <p class="text-[15px] font-medium text-ink">{{ $talk->title }}</p>
                    <p class="mt-1.5 text-[12px] text-muted">{{ $talk->speakerNames() }}</p>
                </div>
                <div class="col-start-2 md:col-start-auto">
                    <x-track-badge :track="$talk->track" wide />
                </div>
                <div class="col-start-2 md:col-start-auto md:flex md:justify-end">
                    <livewire:favorite-button :talk="$talk" :favorited="in_array($talk->id, $this->favoriteIds)" :key="'fav-'.$talk->id.'-'.(int) in_array($talk->id, $this->favoriteIds)" />
                </div>
            </div>
        @empty
            <div class="px-6 py-14 text-center">
                <p class="text-[15px] font-medium">Докладов по этому треку пока нет</p>
                <p class="mt-1 text-[13px] text-muted">Попробуйте выбрать другой трек.</p>
                <button type="button" wire:click="setTrack(null)" class="btn-outline mt-5 h-10">Показать все доклады</button>
            </div>
        @endforelse
    </div>

    @if ($showSeats)
        @php($left = $event->seatsLeft())
        <div class="mt-5 flex items-start gap-4 rounded-[14px] border border-[#BFDBFE] bg-brand-soft px-6 py-5">
            <x-dm-icon name="users" class="mt-0.5 size-5 shrink-0 text-brand" />
            <div>
                <p class="text-[13px] font-semibold text-ink">
                    @if ($left > 0)
                        {{ $left }} {{ \App\Support\Plural::ru('место|места|мест', $left) }} свободно
                    @else
                        Свободных мест нет
                    @endif
                </p>
                <p class="mt-1 text-[12px] text-muted">Если места закончатся, откроется лист ожидания. При освобождении места первый участник из очереди станет зарегистрированным автоматически.</p>
            </div>
        </div>
    @endif

    @if ($showAllLink)
        <div class="mt-10 flex justify-center">
            <a href="{{ route('events.show', $event) }}" class="btn-outline h-11">
                Вся программа
                <x-dm-icon name="arrow-right" />
            </a>
        </div>
    @endif
</div>
