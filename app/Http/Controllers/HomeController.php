<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Faq;
use App\Models\Video;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $event = Event::query()
            ->published()
            ->upcoming()
            ->withCount('activeRegistrations')
            ->first();

        $speakers = $event
            ? $event->speakersQuery()
                ->with(['track', 'talks' => fn ($q) => $q->where('event_id', $event->id)])
                ->ordered()
                ->take(4)
                ->get()
            : collect();

        $videos = Video::query()
            ->published()
            ->with(['talk.event', 'talk.track', 'talk.speakers'])
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('pages.home', [
            'event' => $event,
            'speakers' => $speakers,
            'videos' => $videos,
            'faqs' => Faq::query()->published()->get(),
        ]);
    }
}
