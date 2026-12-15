<?php

namespace App\Http\Controllers;

use App\Models\CaseStudy;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    public function index(): View
    {
        return view('portfolio.index', [
            'caseStudies' => CaseStudy::published()->ordered()->with(['sector', 'division'])->get(),
        ]);
    }

    public function show(CaseStudy $caseStudy): View
    {
        abort_unless($caseStudy->is_published, 404);

        return view('portfolio.show', [
            'study' => $caseStudy->load(['sector', 'division', 'technologies']),
            'others' => CaseStudy::published()->ordered()->whereKeyNot($caseStudy->id)->take(2)->get(),
        ]);
    }
}
