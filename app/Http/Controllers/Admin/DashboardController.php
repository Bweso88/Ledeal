<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactRequest;
use App\Support\SiteUpdate;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $stats = collect(config('admin.resources'))->map(fn ($class) => [
            'label' => $class::$label, 'icon' => $class::$icon, 'count' => $class::$model::count(),
        ]);

        return view('admin.dashboard', [
            'stats' => $stats,
            'requests' => ContactRequest::latest()->take(6)->get(),
            'newRequests' => ContactRequest::where('status', 'new')->count(),
            'updatePending' => SiteUpdate::pending(),
        ]);
    }
}
