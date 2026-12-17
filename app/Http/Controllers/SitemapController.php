<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Speaker;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $urls = collect([
            ['loc' => route('home'), 'lastmod' => now()],
            ['loc' => route('speakers.index'), 'lastmod' => now()],
            ['loc' => route('archive'), 'lastmod' => now()],
        ]);

        Event::query()->published()->get(['slug', 'updated_at'])
            ->each(fn (Event $e) => $urls->push(['loc' => route('events.show', $e), 'lastmod' => $e->updated_at]));

        Speaker::query()->published()->get(['slug', 'updated_at'])
            ->each(fn (Speaker $s) => $urls->push(['loc' => route('speakers.show', $s), 'lastmod' => $s->updated_at]));

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n"
            .'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";

        foreach ($urls as $url) {
            $xml .= '  <url><loc>'.e($url['loc']).'</loc><lastmod>'.$url['lastmod']->toAtomString().'</lastmod></url>'."\n";
        }

        $xml .= '</urlset>';

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}
