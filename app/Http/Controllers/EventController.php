<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class EventController extends Controller
{
    /** «Программа» в меню — ближайший митап */
    public function next(): RedirectResponse
    {
        $event = Event::nextUpcoming()
            ?? Event::query()->published()->past()->first();

        abort_unless($event, 404);

        return redirect()->route('events.show', $event);
    }

    public function show(Event $event): View
    {
        abort_unless($event->is_published, 404);

        $event->loadCount('activeRegistrations');

        $speakers = $event->speakersQuery()
            ->with(['track', 'talks' => fn ($q) => $q->where('event_id', $event->id)])
            ->ordered()
            ->get();

        return view('events.show', [
            'event' => $event,
            'speakers' => $speakers,
        ]);
    }
}
