<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\CaseStudy;
use App\Models\Division;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $entries = []; // each entry: [routeName, params, lastmod]

        foreach (['home', 'services.index', 'ai', 'engineering', 'industries', 'portfolio.index', 'insights.index', 'about', 'contact'] as $name) {
            $entries[] = [$name, [], null];
        }
        foreach (Division::published()->ordered()->get() as $m) {
            $entries[] = ['services.show', ['division' => $m], $m->updated_at];
        }
        foreach (CaseStudy::published()->ordered()->get() as $m) {
            $entries[] = ['portfolio.show', ['caseStudy' => $m], $m->updated_at];
        }
        foreach (Article::published()->ordered()->get() as $m) {
            $entries[] = ['insights.show', ['article' => $m], $m->updated_at];
        }

        return response()->view('sitemap', ['entries' => $entries, 'locales' => array_keys(config('agency.locales'))])
            ->header('Content-Type', 'application/xml');
    }
}
