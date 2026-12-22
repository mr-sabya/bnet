<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Service;

class SitemapController extends Controller
{
    public function index()
    {
        $urls = [
            [route('home'), null],
            [route('about'), null],
            [route('service'), null],
            [route('contact'), null],
            [route('quote'), null],
            [route('payment'), null],
        ];

        if (Post::published()->exists()) {
            $urls[] = [route('post.index'), null];
        }
        foreach (Service::select('slug', 'updated_at')->get() as $s) {
            $urls[] = [route('service.show', $s->slug), $s->updated_at];
        }
        foreach (Post::published()->select('slug', 'updated_at')->get() as $p) {
            $urls[] = [route('post.show', $p->slug), $p->updated_at];
        }

        return response()->view('frontend.sitemap', ['urls' => $urls])->header('Content-Type', 'application/xml');
    }

    public function robots()
    {
        $body = "User-agent: *\nDisallow: /admin\nDisallow: /livewire/\n\nSitemap: " . url('/sitemap.xml') . "\n";

        return response($body, 200, ['Content-Type' => 'text/plain']);
    }
}
