<?php

namespace Tests\Unit;

use App\Models\Sector;
use Tests\TestCase;

class HasTranslationsTest extends TestCase
{
    public function test_reads_current_locale_with_fallback(): void
    {
        $sector = new Sector(['name' => ['fr' => 'Santé', 'en' => 'Healthcare'], 'summary' => ['fr' => 'Seulement FR', 'en' => '']]);

        app()->setLocale('en');
        $this->assertSame('Healthcare', $sector->name);
        $this->assertSame('Seulement FR', $sector->summary, 'falls back to another filled locale');

        app()->setLocale('fr');
        $this->assertSame('Santé', $sector->name);
        $this->assertSame('Santé', $sector->toArray()['name']);
    }

    public function test_plain_values_are_stored_for_the_current_locale(): void
    {
        app()->setLocale('en');
        $sector = new Sector(['name' => ['fr' => 'Santé', 'en' => 'Health']]);
        $sector->name = 'Healthcare';
        $sector->challenges = ['One', 'Two'];

        $this->assertSame(['fr' => 'Santé', 'en' => 'Healthcare'], $sector->getTranslations('name'));
        $this->assertSame(['en' => ['One', 'Two']], $sector->getTranslations('challenges'));
    }
}
