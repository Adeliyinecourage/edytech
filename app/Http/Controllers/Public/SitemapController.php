<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Service;

class SitemapController extends Controller
{
    public function __invoke()
    {
        // [url, lastmod|null]. Only pages that are meant to be found: no admin,
        // no thank-you pages, no drafts or archived services.
        $entries = [
            [route('home'), null],
            [route('about'), null],
            [route('services.index'), null],
            [route('faqs.index'), null],
            [route('booking.create'), null],
            [route('training.apply'), null],
            [route('contact.create'), null],
            [route('legal.show', 'privacy'), null],
            [route('legal.show', 'terms'), null],
            [route('legal.show', 'cookies'), null],
        ];

        foreach (Service::published()->ordered()->get(['slug', 'updated_at']) as $service) {
            $entries[] = [route('services.show', $service->slug), $service->updated_at?->toDateString()];
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";
        foreach ($entries as [$url, $lastmod]) {
            $xml .= '  <url><loc>'.htmlspecialchars($url, ENT_XML1 | ENT_QUOTES, 'UTF-8').'</loc>';
            if ($lastmod) {
                $xml .= '<lastmod>'.$lastmod.'</lastmod>';
            }
            $xml .= "</url>\n";
        }
        $xml .= '</urlset>'."\n";

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}
