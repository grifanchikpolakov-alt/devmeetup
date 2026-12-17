<?php

namespace App\Livewire;

use App\Models\Event;
use App\Models\Track;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\Component;

/**
 * Программа митапа с фильтром по трекам.
 */
class ProgramSchedule extends Component
{
    public Event $event;

    /** slug трека; null — «Все» */
    #[Url(as: 'track', except: null)]
    public ?string $track = null;

    /** На главной показываем кнопку «Вся программа» */
    public bool $showAllLink = false;

    /** Заголовок блока (на главной и на странице митапа отличается) */
    public string $heading = 'Полная программа';

    public ?string $eyebrow = 'Расписание';

    public ?string $subtitle = 'Отфильтруйте доклады по интересующему треку.';

    /** Плашка о свободных местах под таблицей (страница митапа) */
    public bool $showSeats = false;

    public function setTrack(?string $slug): void
    {
        $this->track = $slug ?: null;
        unset($this->talks);
    }

    /** @return Collection<int, Track> */
    #[Computed]
    public function tracks(): Collection
    {
        return Track::query()
            ->whereHas('talks', fn ($q) => $q->where('event_id', $this->event->id))
            ->orderBy('sort')
            ->get();
    }

    #[Computed]
    public function talks(): Collection
    {
        return $this->event->talks()
            ->with(['track', 'speakers'])
            ->when($this->track, fn ($q) => $q->whereHas('track', fn ($t) => $t->where('slug', $this->track)))
            ->get();
    }

    /** @return array<int, int> id докладов в избранном текущего пользователя */
    #[Computed]
    public function favoriteIds(): array
    {
        $user = auth()->user();

        if (! $user) {
            return [];
        }

        return $user->favoriteTalks()
            ->where('event_id', $this->event->id)
            ->pluck('talks.id')
            ->all();
    }

    public function render(): View
    {
        return view('livewire.program-schedule');
    }
}
