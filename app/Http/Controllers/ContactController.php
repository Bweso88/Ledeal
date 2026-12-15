<?php

namespace App\Http\Controllers;

use App\Models\ContactRequest;
use App\Models\Division;
use App\Models\Sector;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function show(): View
    {
        return view('pages.contact', [
            'divisions' => Division::published()->ordered()->get(),
            'sectors' => Sector::published()->ordered()->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190'],
            'company' => ['nullable', 'string', 'max:160'],
            'organization_type' => ['nullable', 'string', 'max:80'],
            'division_id' => ['nullable', Rule::exists('divisions', 'id')],
            'budget' => ['nullable', Rule::in(array_keys(__('site.contact.budgets')))],
            'message' => ['required', 'string', 'min:20', 'max:5000'],
            'website' => ['prohibited'], // honeypot
        ]);

        ContactRequest::create($data + ['locale' => app()->getLocale(), 'status' => 'new']);

        return redirect()->route('contact')->with('status', __('site.contact.success'));
    }
}
