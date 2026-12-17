<?php

namespace Database\Seeders;

use App\Models\AiSolution;
use App\Models\Article;
use App\Models\Capability;
use App\Models\CaseStudy;
use App\Models\Division;
use App\Models\Sector;
use App\Models\Service;
use App\Models\Technology;
use Illuminate\Database\Seeder;

/**
 * Loads the bilingual catalog from database/seeders/data/*.php. Idempotent (updateOrCreate by slug).
 */
class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $data = fn (string $file) => require __DIR__."/data/{$file}.php";

        foreach ($data('technologies') as $i => [$slug, $name, $category]) {
            Technology::updateOrCreate(['slug' => $slug], ['name' => $name, 'category' => $category, 'sort_order' => $i]);
        }
        $tech = fn (array $slugs) => Technology::whereIn('slug', $slugs)->pluck('id');

        foreach ($data('divisions') as $d) {
            $division = Division::updateOrCreate(['slug' => $d['slug']], [
                'number' => $d['number'], 'icon' => $d['icon'], 'accent' => $d['accent'], 'sort_order' => $d['number'],
                'name' => $d['name'], 'tagline' => $d['tagline'], 'summary' => $d['summary'],
                'description' => $d['description'], 'expertise' => $d['expertise'],
                'seo_title' => $d['name'], 'seo_description' => $d['summary'],
            ]);

            foreach ($d['services'] as $i => [$slug, $icon, $nameFr, $nameEn, $sumFr, $sumEn, $featured]) {
                Service::updateOrCreate(['slug' => $slug], [
                    'division_id' => $division->id, 'icon' => $icon, 'sort_order' => $i, 'is_featured' => $featured,
                    'name' => ['fr' => $nameFr, 'en' => $nameEn], 'summary' => ['fr' => $sumFr, 'en' => $sumEn],
                ]);
            }
        }
        $division = fn (?string $slug) => $slug ? Division::where('slug', $slug)->value('id') : null;

        foreach ($data('capabilities') as $i => $c) {
            $capability = Capability::updateOrCreate(['slug' => $c['slug']], [
                'page' => $c['page'], 'division_id' => $division($c['division']), 'icon' => $c['icon'], 'visual' => $c['visual'], 'sort_order' => $i,
            ] + array_intersect_key($c, array_flip(['title', 'summary', 'problem', 'solution', 'technology', 'value', 'approach'])));
            $capability->technologies()->sync($tech($c['techs']));
        }

        foreach ($data('sectors') as $i => [$slug, $icon, $name, $summary, $challenges]) {
            Sector::updateOrCreate(['slug' => $slug], compact('icon', 'name', 'summary', 'challenges') + ['sort_order' => $i]);
        }

        foreach ($data('ai_solutions') as $i => [$slug, $icon, $mockup, $title, $problem, $steps, $outcome]) {
            AiSolution::updateOrCreate(['slug' => $slug], compact('icon', 'mockup', 'title', 'problem', 'steps', 'outcome') + ['sort_order' => $i]);
        }

        // The illustrative scenarios of the first version were replaced by real projects.
        CaseStudy::where('kind', 'concept')->whereIn('slug', [
            'concept-banking-knowledge-assistant', 'concept-insurance-claims-automation',
            'concept-public-services-platform', 'concept-health-data-platform',
        ])->delete();

        foreach ($data('case_studies') as $i => $c) {
            $study = CaseStudy::updateOrCreate(['slug' => $c['slug']], [
                'kind' => $c['kind'], 'url' => $c['url'], 'cover_image' => $c['cover_image'] ?? null, 'gallery' => $c['gallery'] ?? null, 'visual' => $c['visual'], 'is_featured' => $c['featured'], 'sort_order' => $i,
                'sector_id' => Sector::where('slug', $c['sector'])->value('id'), 'division_id' => $division($c['division']),
                'seo_title' => $c['title'], 'seo_description' => $c['summary'],
            ] + array_intersect_key($c, array_flip(['client', 'title', 'summary', 'challenge', 'solution', 'outcome', 'metrics'])));
            $study->technologies()->sync($tech($c['techs']));
        }

        foreach ($data('articles') as $a) {
            Article::updateOrCreate(['slug' => $a['slug']], [
                'category' => $a['category'], 'reading_time' => $a['reading_time'], 'author' => config('agency.name'),
                'published_at' => now()->subDays($a['days_ago'])->startOfDay(),
                'title' => $a['title'], 'excerpt' => $a['excerpt'], 'body' => $a['body'],
                'seo_title' => $a['title'], 'seo_description' => $a['excerpt'],
            ]);
        }
    }
}
