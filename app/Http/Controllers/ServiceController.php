<?php

namespace App\Http\Controllers;

use App\Models\Division;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(): View
    {
        return view('services.index', [
            'divisions' => Division::published()->ordered()
                ->with(['services' => fn ($q) => $q->published()->ordered()])
                ->get(),
        ]);
    }

    public function show(Division $division): View
    {
        abort_unless($division->is_published, 404);

        $division->load([
            'services' => fn ($q) => $q->published()->ordered(),
            'capabilities' => fn ($q) => $q->published()->ordered(),
            'caseStudies' => fn ($q) => $q->published()->ordered(),
        ]);

        return view('services.show', [
            'division' => $division,
            'others' => Division::published()->ordered()->whereKeyNot($division->id)->get(),
        ]);
    }
}
