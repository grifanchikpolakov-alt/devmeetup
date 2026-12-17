<?php

namespace App\Livewire;

use App\Models\Talk;
use App\Services\FavoriteService;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Locked;
use Livewire\Component;

/**
 * Кнопка «В избранное» — мгновенно переключает состояние без перезагрузки.
 */
class FavoriteButton extends Component
{
    #[Locked]
    public int $talkId;

    public bool $favorited = false;

    /** full — кнопка с текстом (программа), icon — только сердце (кабинет) */
    #[Locked]
    public string $variant = 'full';

    public function mount(Talk $talk, ?bool $favorited = null, string $variant = 'full'): void
    {
        $this->talkId = $talk->id;
        $this->variant = $variant;
        $this->favorited = $favorited ?? (bool) auth()->user()?->hasFavorited($talk);
    }

    public function toggle(FavoriteService $favorites): void
    {
        $user = auth()->user();

        if (! $user) {
            session()->put('url.intended', url()->previous());
            $this->redirectRoute('login');

            return;
        }

        $talk = Talk::query()->findOrFail($this->talkId);

        $this->favorited = $favorites->toggle($user, $talk);

        $this->dispatch('favorites-updated', talkId: $this->talkId, favorited: $this->favorited);
    }

    public function render(): View
    {
        return view('livewire.favorite-button');
    }
}
