<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;

class RobotsController extends Controller
{
    public function __invoke()
    {
        // Anything that is not the live production site (local, staging) asks
        // search engines to stay away entirely.
        if (! app()->isProduction()) {
            $body = "User-agent: *\nDisallow: /\n";
        } else {
            $body = implode("\n", [
                'User-agent: *',
                'Disallow: /admin',
                'Disallow: /book-a-repair/thank-you',
                'Disallow: /microsoldering-training/thank-you',
                '',
                'Sitemap: '.route('sitemap'),
                '',
            ]);
        }

        return response($body, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
