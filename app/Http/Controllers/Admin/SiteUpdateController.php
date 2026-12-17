<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\SiteUpdate;
use Illuminate\Http\RedirectResponse;

class SiteUpdateController extends Controller
{
    public function __invoke(): RedirectResponse
    {
        SiteUpdate::apply();

        return redirect()->route('admin.dashboard')->with('status', 'Mise à jour appliquée : le contenu du site est à jour.');
    }
}
