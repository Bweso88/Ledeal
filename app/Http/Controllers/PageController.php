<?php

namespace App\Http\Controllers;

use App\Models\AiSolution;
use App\Models\Article;
use App\Models\Capability;
use App\Models\CaseStudy;
use App\Models\Division;
use App\Models\Sector;
use App\Models\Technology;
use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        return view('pages.home', [
            'divisions' => Division::published()->ordered()->withCount(['services' => fn ($q) => $q->published()])->get(),
            'aiSolutions' => AiSolution::published()->ordered()->get(),
            'sectors' => Sector::published()->ordered()->get(),
            'caseStudies' => CaseStudy::published()->where('is_featured', true)->ordered()->with('sector')->take(4)->get(),
            'articles' => Article::published()->ordered()->take(3)->get(),
        ]);
    }

    public function ai(): View
    {
        return view('pages.ai', [
            'capabilities' => Capability::published()->forPage('ai')->ordered()->with('technologies')->get(),
            'aiSolutions' => AiSolution::published()->ordered()->get(),
        ]);
    }

    public function engineering(): View
    {
        return view('pages.engineering', [
            'capabilities' => Capability::published()->forPage('engineering')->ordered()->with('technologies')->get(),
            'technologies' => Technology::published()->ordered()->get()->groupBy('category'),
        ]);
    }

    public function industries(): View
    {
        return view('pages.industries', [
            'sectors' => Sector::published()->ordered()->get(),
        ]);
    }

    public function about(): View
    {
        return view('pages.about');
    }
}
