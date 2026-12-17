<?php

namespace App\Livewire;

use App\Enums\RegistrationOutcome;
use App\Exceptions\RegistrationClosedException;
use App\Http\Requests\StoreRegistrationRequest;
use App\Models\Event;
use App\Models\Registration;
use App\Models\Track;
use App\Models\WaitlistEntry;
use App\Services\RegistrationService;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Component;

/**
 * Регистрация на мероприятие с проверкой лимита мест и листом ожидания.
 */
class RegistrationForm extends Component
{
    #[Locked]
    public int $eventId;

    public string $name = '';

    public string $email = '';

    public string $company = '';

    public ?int $track_id = null;

    public bool $consent = false;

    public ?string $flash = null;

    public string $flashType = 'success';

    public function mount(Event $event): void
    {
        $this->eventId = $event->id;

        $user = auth()->user();
        $this->name = (string) $user->name;
        $this->email = (string) $user->email;
        $this->company = (string) $user->company;
        $this->track_id = $this->tracks->first()?->id;
    }

    #[Computed]
    public function event(): Event
    {
        return Event::query()->withCount('activeRegistrations')->findOrFail($this->eventId);
    }

    /** @return Collection<int, Track> */
    #[Computed]
    public function tracks(): Collection
    {
        $eventTracks = Track::query()
            ->whereHas('talks', fn ($q) => $q->where('event_id', $this->eventId))
            ->orderBy('sort')
            ->get();

        return $eventTracks->isNotEmpty() ? $eventTracks : Track::query()->orderBy('sort')->get();
    }

    #[Computed]
    public function registration(): ?Registration
    {
        return Registration::query()
            ->where('event_id', $this->eventId)
            ->where('user_id', auth()->id())
            ->active()
            ->first();
    }

    #[Computed]
    public function waitlistEntry(): ?WaitlistEntry
    {
        return WaitlistEntry::query()
            ->where('event_id', $this->eventId)
            ->where('user_id', auth()->id())
            ->waiting()
            ->first();
    }

    public function selectTrack(int $trackId): void
    {
        $this->track_id = $trackId;
    }

    public function submit(RegistrationService $service): void
    {
        $request = new StoreRegistrationRequest;

        $data = $this->validate(
            collect($request->rules())->except('email')->all(),
            $request->messages(),
            $request->attributes(),
        );

        $user = auth()->user();
        $user->update([
            'name' => $data['name'],
            'company' => $data['company'] ?: null,
        ]);

        try {
            $outcome = $service->register($this->event, $user, [
                'track_id' => $data['track_id'] ?? null,
                'company' => $data['company'] ?: null,
            ]);
        } catch (RegistrationClosedException $e) {
            $this->flash = $e->getMessage();
            $this->flashType = 'error';

            return;
        }

        $this->flash = $outcome->message();
        $this->flashType = $outcome === RegistrationOutcome::Registered ? 'success' : 'info';

        unset($this->event, $this->registration, $this->waitlistEntry);
    }

    public function render(): View
    {
        return view('livewire.registration-form');
    }
}
