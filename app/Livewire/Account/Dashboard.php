<?php

namespace App\Livewire\Account;

use App\Models\Registration;
use App\Models\Talk;
use App\Models\WaitlistEntry;
use App\Services\RegistrationService;
use App\Services\WaitlistService;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;

/**
 * Личный кабинет: статус регистрации, билет, избранные доклады, лист ожидания.
 */
class Dashboard extends Component
{
    public ?string $flash = null;

    /** @return Collection<int, Registration> */
    #[Computed]
    public function registrations(): Collection
    {
        return auth()->user()->registrations()
            ->active()
            ->whereHas('event', fn ($q) => $q->where('starts_at', '>=', now()->startOfDay()))
            ->with(['event' => fn ($q) => $q->withCount('activeRegistrations'), 'track'])
            ->get()
            ->sortBy('event.starts_at')
            ->values();
    }

    #[Computed]
    public function pastRegistrations(): Collection
    {
        return auth()->user()->registrations()
            ->active()
            ->whereHas('event', fn ($q) => $q->where('starts_at', '<', now()->startOfDay()))
            ->with('event')
            ->get();
    }

    /** @return Collection<int, WaitlistEntry> */
    #[Computed]
    public function waitlist(): Collection
    {
        return auth()->user()->waitlistEntries()
            ->waiting()
            ->with('event')
            ->get();
    }

    /** @return Collection<int, Talk> */
    #[Computed]
    public function favorites(): Collection
    {
        return auth()->user()->favoriteTalks()
            ->with(['track', 'speakers', 'event'])
            ->orderBy('starts_at')
            ->get();
    }

    #[On('favorites-updated')]
    public function refreshFavorites(): void
    {
        unset($this->favorites);
    }

    public function cancelRegistration(int $registrationId, RegistrationService $service): void
    {
        $registration = Registration::query()->findOrFail($registrationId);

        Gate::authorize('cancel', $registration);

        $service->cancel($registration);

        $this->flash = 'Регистрация отменена. Место передано следующему участнику из листа ожидания.';
        unset($this->registrations);
    }

    public function leaveWaitlist(int $entryId, WaitlistService $service): void
    {
        $entry = WaitlistEntry::query()->findOrFail($entryId);

        Gate::authorize('leave', $entry);

        $service->leave($entry);

        $this->flash = 'Вы покинули лист ожидания.';
        unset($this->waitlist);
    }

    public function render(): View
    {
        return view('livewire.account.dashboard', [
            'user' => auth()->user(),
        ]);
    }
}
