<?php

use Illuminate\Support\Facades\Route;

if (! function_exists('tr')) {
    /** Inline bilingual text, used for sample content inside visual mockups. */
    function tr(string $fr, string $en): string
    {
        return app()->getLocale() === 'en' ? $en : $fr;
    }
}

if (! function_exists('localized_url')) {
    /** The current page in another locale (falls back to that locale's home page). */
    function localized_url(string $locale): string
    {
        $route = Route::current();

        if (! $route || ! $route->getName() || ! in_array('locale', $route->parameterNames(), true)) {
            return route('home', ['locale' => $locale]);
        }

        return route($route->getName(), array_merge($route->parameters(), ['locale' => $locale]));
    }
}
