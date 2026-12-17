<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class RegistrationController extends Controller
{
    /** Кнопка «Регистрация» в шапке — регистрация на ближайший митап */
    public function next(): RedirectResponse
    {
        $event = Event::nextUpcoming();

        if (! $event) {
            return redirect()->route('home');
        }

        return redirect()->route('registration.create', $event);
    }

    public function create(Event $event): View
    {
        abort_unless($event->is_published, 404);

        $event->loadCount('activeRegistrations');

        return view('registration.create', ['event' => $event]);
    }
}
