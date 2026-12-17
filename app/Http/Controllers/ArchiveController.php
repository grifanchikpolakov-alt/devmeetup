<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Contracts\View\View;

class ArchiveController extends Controller
{
    public function __invoke(): View
    {
        $pastEvents = Event::query()
            ->published()
            ->past()
            ->take(6)
            ->get();

        return view('archive.index', ['pastEvents' => $pastEvents]);
    }
}
