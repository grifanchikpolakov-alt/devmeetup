<?php

namespace App\Livewire;

use App\Models\Track;
use App\Models\Video;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\Component;

/**
 * Архив докладов с видео: фильтр по треку и подгрузка «Показать ещё».
 */
class ArchiveBrowser extends Component
{
    #[Url(as: 'track', except: null)]
    public ?string $track = null;

    public int $perPage = 6;

    public function setTrack(?string $slug): void
    {
        $this->track = $slug ?: null;
        $this->perPage = 6;
    }

    public function loadMore(): void
    {
        $this->perPage += 6;
    }

    /** @return Collection<int, Track> */
    #[Computed]
    public function tracks(): Collection
    {
        return Track::query()->whereHas('talks.videos')->orderBy('sort')->get();
    }

    private function query(): Builder
    {
        return Video::query()
            ->published()
            ->whereHas('talk', fn (Builder $q) => $q
                ->when($this->track, fn (Builder $q) => $q->whereHas('track', fn (Builder $t) => $t->where('slug', $this->track))));
    }

    #[Computed]
    public function total(): int
    {
        return $this->query()->count();
    }

    #[Computed]
    public function videos(): Collection
    {
        return $this->query()
            ->with(['talk.event', 'talk.track', 'talk.speakers'])
            ->latest('published_at')
            ->take($this->perPage)
            ->get();
    }

    public function render(): View
    {
        return view('livewire.archive-browser');
    }
}
