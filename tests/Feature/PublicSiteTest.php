<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\CaseStudy;
use App\Models\ContactRequest;
use App\Models\Division;
use Database\Seeders\CatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PublicSiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed(CatalogSeeder::class);
    }

    public static function pages(): array
    {
        return [['/'], ['/services'], ['/ai-innovation'], ['/engineering'], ['/industries'], ['/portfolio'], ['/insights'], ['/about'], ['/contact']];
    }

    #[DataProvider('pages')]
    public function test_every_page_renders_in_both_languages(string $path): void
    {
        foreach (['fr', 'en'] as $locale) {
            $this->get("/{$locale}".rtrim($path, '/'))
                ->assertOk()
                ->assertSee('<html lang="'.$locale.'">', false)
                ->assertSee('hreflang="fr"', false)
                ->assertSee('hreflang="en"', false);
        }
    }

    public function test_root_redirects_to_a_locale_and_unknown_locales_404(): void
    {
        $this->get('/', ['Accept-Language' => 'fr-FR,fr;q=0.9'])->assertRedirect('/fr');
        $this->get('/', ['Accept-Language' => 'de-DE'])->assertRedirect('/fr');
        $this->get('/', ['Accept-Language' => 'en-US,en;q=0.9'])->assertRedirect('/en');
        $this->get('/de')->assertNotFound();
    }

    public function test_homepage_carries_the_new_positioning(): void
    {
        $this->get('/en')->assertSee('Engineering Intelligence. Building the Future.')
            ->assertSee('More Than Code. We Engineer Digital Transformation.')
            ->assertSee('Concept demonstrations');
        $this->get('/fr')->assertSee('L’intelligence au service de l’ingénierie. L’innovation au service de votre avenir.');
    }

    public function test_detail_pages_render_and_unpublished_content_is_hidden(): void
    {
        $division = Division::first();
        $this->get("/en/services/{$division->slug}")->assertOk()->assertSee($division->translate('name', 'en'));
        $this->get('/fr/portfolio/ka-i-congo')->assertOk()->assertSee('Projet client')->assertSee('https://www.ka-icongo.com', false);
        $this->get('/en/insights/'.Article::first()->slug)->assertOk();

        $division->update(['is_published' => false]);
        $this->get("/fr/services/{$division->slug}")->assertNotFound();
    }

    public function test_portfolio_shows_the_real_projects_and_no_illustrative_scenarios(): void
    {
        $this->get('/en/portfolio')
            ->assertSee('Scolia')->assertSee('YOSEFA')->assertSee('Taxi Manager')->assertSee('KA-I CONGO')->assertSee('GERIA')
            ->assertDontSee('Illustrative scenario');
        $this->assertSame(0, CaseStudy::where('kind', 'concept')->count());
        $this->get('/fr')->assertSee('Nos réalisations')->assertSee('Brazzaville');
    }

    public function test_ai_and_engineering_pages_explain_each_offer(): void
    {
        $this->get('/en/ai-innovation')
            ->assertSee('AI Governance and Security')->assertSee('RAG and Enterprise Knowledge Systems')
            ->assertSee('The business problem')->assertSee('Implementation approach');
        $this->get('/en/engineering')->assertSee('Quality Engineering')->assertSee('Maintainability');
    }

    public function test_contact_form_stores_the_request(): void
    {
        $this->post('/fr/contact', [
            'name' => 'Awa Diop', 'email' => 'awa@example.com', 'company' => 'Banque X',
            'division_id' => Division::first()->id, 'budget' => '50-150k',
            'message' => 'Nous souhaitons déployer un assistant de connaissances pour nos agences.',
        ])->assertRedirect('/fr/contact')->assertSessionHas('status');

        $this->assertDatabaseHas('contact_requests', ['email' => 'awa@example.com', 'locale' => 'fr', 'status' => 'new']);
    }

    public function test_contact_form_validates_and_rejects_bots(): void
    {
        $this->post('/en/contact', ['name' => '', 'email' => 'nope', 'message' => 'short'])
            ->assertSessionHasErrors(['name', 'email', 'message']);
        $this->post('/en/contact', ['name' => 'Bot', 'email' => 'b@example.com', 'message' => str_repeat('spam ', 10), 'website' => 'x'])
            ->assertSessionHasErrors('website');
        $this->assertSame(0, ContactRequest::count());
    }

    public function test_sitemap_lists_both_locales(): void
    {
        $this->get('/sitemap.xml')->assertOk()
            ->assertSee(url('/fr/ai-innovation'), false)
            ->assertSee(url('/en/services/'.Division::first()->slug), false);
    }

    public function test_project_pages_show_real_screenshots(): void
    {
        $this->get('/fr/portfolio/taxi-manager')->assertOk()
            ->assertSee('images/portfolio/taxi-manager/cover.webp')
            ->assertSee('images/portfolio/taxi-manager/admin-flotte.webp')
            ->assertSee('Captures d’écran');
        $this->get('/en/portfolio/scolia')->assertOk()->assertSee('Screenshots')->assertSee('Parent home — Les Palmiers School');
        $this->get('/en/portfolio/geria')->assertOk()
            ->assertSee('images/portfolio/geria/programmes.webp')
            ->assertSee('Partnership page: GERIA’s partners and their contact details', false);
        $this->get('/fr/portfolio')->assertOk()->assertSee('images/portfolio/yosefa/cover.webp')->assertSee('images/portfolio/ka-i-congo/cover.webp');
        foreach (CaseStudy::whereNotNull('cover_image')->get() as $study) {
            $this->assertFileExists(public_path($study->cover_image));
            foreach ($study->screenshots() as $shot) {
                $this->assertFileExists(public_path($shot['src']));
            }
        }
    }
}
