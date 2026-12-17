<div>
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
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
        <p class="text-[12px] text-muted">{{ $this->total }} {{ \App\Support\Plural::ru('доклад|доклада|докладов', $this->total) }}</p>
    </div>

    <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3" wire:loading.class="opacity-60" wire:target="setTrack,loadMore">
        @forelse ($this->videos as $video)
            <x-video-card :video="$video" wire:key="video-{{ $video->id }}" />
        @empty
            <div class="card col-span-full px-6 py-14 text-center">
                <p class="text-[15px] font-medium">Записей по этому треку пока нет</p>
                <p class="mt-1 text-[13px] text-muted">Видео появляются в архиве через неделю после митапа.</p>
            </div>
        @endforelse
    </div>

    @if ($this->total > $this->videos->count())
        <div class="mt-10 flex justify-center">
            <button type="button" wire:click="loadMore" class="btn-outline h-11">
                <span wire:loading.remove wire:target="loadMore">Показать ещё</span>
                <span wire:loading wire:target="loadMore">Загружаем…</span>
            </button>
        </div>
    @endif
</div>
