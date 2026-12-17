<?php

namespace Tests\Feature;

use App\Models\CaseStudy;
use App\Models\ContactRequest;
use App\Models\Division;
use App\Models\Service;
use App\Models\Technology;
use App\Models\User;
use App\Support\SiteUpdate;
use Database\Seeders\CatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed(CatalogSeeder::class);
        $this->admin = User::factory()->create(['is_admin' => true, 'password' => 'secret-password']);
    }

    public function test_guests_are_redirected_and_non_admins_forbidden(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->actingAs(User::factory()->create())->get('/admin')->assertForbidden();
    }

    public function test_admin_can_log_in_and_non_admin_cannot(): void
    {
        $this->post('/admin/login', ['email' => $this->admin->email, 'password' => 'secret-password'])->assertRedirect('/admin');
        $this->post('/admin/logout');

        $user = User::factory()->create(['password' => 'secret-password']);
        $this->post('/admin/login', ['email' => $user->email, 'password' => 'secret-password'])->assertSessionHasErrors('email');
    }

    public function test_every_resource_list_and_form_renders(): void
    {
        $this->actingAs($this->admin)->get('/admin')->assertOk();

        foreach (config('admin.resources') as $slug => $class) {
            $this->get("/admin/{$slug}")->assertOk();
            if ($class::$creatable) {
                $this->get("/admin/{$slug}/create")->assertOk();
            }
            if ($model = $class::$model::first()) {
                $this->get("/admin/{$slug}/{$model->id}/edit")->assertOk();
            }
        }
    }

    public function test_admin_can_create_update_and_delete_a_bilingual_service(): void
    {
        $this->actingAs($this->admin);
        $techs = Technology::take(2)->pluck('id')->all();

        $this->post('/admin/services', [
            'name' => ['fr' => 'Audit IA express', 'en' => 'Express AI audit'],
            'slug' => 'express-ai-audit',
            'division_id' => Division::first()->id,
            'summary' => ['fr' => 'Un diagnostic en deux semaines.', 'en' => 'A two-week assessment.'],
            'technologies' => $techs,
            'sort_order' => 3, 'is_featured' => '1', 'is_published' => '1',
        ])->assertRedirect();

        $service = Service::where('slug', 'express-ai-audit')->firstOrFail();
        $this->assertSame('Express AI audit', $service->translate('name', 'en'));
        $this->assertEqualsCanonicalizing($techs, $service->technologies->pluck('id')->all());
        $this->get('/en/services/'.Division::first()->slug)->assertSee('Express AI audit');

        $this->put("/admin/services/{$service->id}", [
            'name' => ['fr' => 'Audit IA', 'en' => 'AI audit'], 'slug' => 'express-ai-audit',
            'division_id' => Division::first()->id, 'summary' => ['fr' => 'Diagnostic.', 'en' => 'Assessment.'],
            'is_published' => '0',
        ])->assertRedirect();
        $this->assertFalse($service->fresh()->is_published);
        $this->assertCount(0, $service->fresh()->technologies);

        $this->delete("/admin/services/{$service->id}")->assertRedirect('/admin/services');
        $this->assertModelMissing($service);
    }

    public function test_required_translations_must_be_filled_in_both_languages(): void
    {
        $this->actingAs($this->admin)->post('/admin/sectors', [
            'name' => ['fr' => 'Énergie', 'en' => ''], 'slug' => 'energy', 'icon' => 'bolt',
            'summary' => ['fr' => 'Résumé', 'en' => 'Summary'],
        ])->assertSessionHasErrors('name.en');
    }

    public function test_slugs_must_be_unique_and_well_formed(): void
    {
        $this->actingAs($this->admin);
        $existing = Division::first();
        $payload = ['name' => ['fr' => 'X', 'en' => 'X'], 'number' => 9, 'icon' => 'hub', 'accent' => 'sky',
            'tagline' => ['fr' => 'x', 'en' => 'x'], 'summary' => ['fr' => 'x', 'en' => 'x']];

        $this->post('/admin/divisions', $payload + ['slug' => $existing->slug])->assertSessionHasErrors('slug');
        $this->post('/admin/divisions', $payload + ['slug' => 'Bad Slug'])->assertSessionHasErrors('slug');
    }

    public function test_contact_requests_cannot_be_created_from_admin(): void
    {
        $this->actingAs($this->admin)->get('/admin/contact-requests/create')->assertNotFound();
    }

    public function test_admin_can_upload_and_remove_project_images(): void
    {
        $this->actingAs($this->admin);
        $study = CaseStudy::where('slug', 'geria')->firstOrFail();
        $seeded = array_merge([$study->cover_image], array_column($seededGallery = $study->gallery, 'src'));
        $payload = ['kind' => 'project', 'slug' => 'geria', 'is_published' => 1]
            + collect(['title', 'client', 'summary', 'challenge', 'solution', 'outcome'])
                ->mapWithKeys(fn ($f) => [$f => $study->getTranslations($f)])->all();

        $this->put("/admin/case-studies/{$study->id}", $payload + [
            'cover_image' => UploadedFile::fake()->image('cover.png', 1600, 1000),
            'gallery_upload' => [UploadedFile::fake()->image('phone.png', 390, 844), UploadedFile::fake()->image('web.png', 1600, 1000)],
        ])->assertRedirect();

        $study->refresh();
        $added = array_slice($study->gallery, -2);
        $uploaded = array_merge([$study->cover_image], array_column($added, 'src'));
        $this->assertStringStartsWith('images/uploads/', $study->cover_image);
        $this->assertCount(count($seededGallery) + 2, $study->gallery);
        $this->assertSame(['mobile', 'desktop'], array_column($added, 'device'));
        foreach ($uploaded as $path) {
            $this->assertFileExists(public_path($path));
        }
        $this->get('/fr/portfolio/geria')->assertOk()->assertSee($study->cover_image)->assertSee('Captures d’écran');

        // Remove everything: admin uploads are deleted from disk, seeded screenshots are kept.
        $this->put("/admin/case-studies/{$study->id}", $payload + ['cover_image_remove' => 1, 'gallery_remove' => array_column($study->gallery, 'src')])->assertRedirect();
        $study->refresh();
        $this->assertNull($study->cover_image);
        $this->assertNull($study->gallery);
        foreach ($uploaded as $path) {
            $this->assertFileDoesNotExist(public_path($path));
        }
        foreach ($seeded as $path) {
            $this->assertFileExists(public_path($path));
        }
    }

    public function test_admin_can_apply_a_site_update_without_losing_contact_requests(): void
    {
        $stamp = storage_path('app/site-version');
        $backup = is_file($stamp) ? file_get_contents($stamp) : null;
        @unlink($stamp);

        try {
            $this->actingAs($this->admin);
            ContactRequest::create(['name' => 'Awa', 'email' => 'awa@example.com', 'message' => 'Bonjour', 'locale' => 'fr', 'status' => 'new']);
            CaseStudy::where('slug', 'geria')->update(['gallery' => null, 'cover_image' => null]);

            $this->assertTrue(SiteUpdate::pending());
            $this->get('/admin')->assertOk()->assertSee('Appliquer la mise à jour');

            $this->post('/admin/site-update')->assertRedirect('/admin');

            $this->assertFalse(SiteUpdate::pending());
            $this->assertSame('images/portfolio/geria/cover.webp', CaseStudy::where('slug', 'geria')->value('cover_image'));
            $this->assertSame(1, ContactRequest::count());
            $this->get('/admin')->assertOk()->assertDontSee('Appliquer la mise à jour');
        } finally {
            $backup === null ? @unlink($stamp) : file_put_contents($stamp, $backup);
        }
    }

    public function test_guests_cannot_apply_a_site_update(): void
    {
        $this->post('/admin/site-update')->assertRedirect('/admin/login');
    }
}
