<?php

namespace App\Http\Controllers;

use App\Models\Speaker;
use Illuminate\Contracts\View\View;

class SpeakerController extends Controller
{
    public function index(): View
    {
        $speakers = Speaker::query()
            ->published()
            ->with(['track', 'talks'])
            ->ordered()
            ->get();

        return view('speakers.index', ['speakers' => $speakers]);
    }

    public function show(Speaker $speaker): View
    {
        abort_unless($speaker->is_published, 404);

        $speaker->load(['track', 'talks.event', 'talks.track', 'talks.video']);

        return view('speakers.show', ['speaker' => $speaker]);
    }
}
