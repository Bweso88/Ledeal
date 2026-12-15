<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/**
 * Content catalog of the agency. Every translatable column is JSON: {"fr": ..., "en": ...}.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_admin')->default(false)->after('password');
        });

        Schema::create('divisions', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->unsignedTinyInteger('number');
            $table->string('icon')->default('hub');
            $table->string('accent')->default('sky');
            $table->json('name');
            $table->json('tagline')->nullable();
            $table->json('summary')->nullable();
            $table->json('description')->nullable();
            $table->json('expertise')->nullable();
            $table->json('seo_title')->nullable();
            $table->json('seo_description')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('technologies', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('category');
            $table->json('description')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('division_id')->constrained()->cascadeOnDelete();
            $table->string('slug')->unique();
            $table->string('icon')->nullable();
            $table->json('name');
            $table->json('summary')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        // Detailed offers shown on the "AI & Innovation" and "Engineering & Technology" pages.
        Schema::create('capabilities', function (Blueprint $table) {
            $table->id();
            $table->string('page'); // ai | engineering
            $table->foreignId('division_id')->nullable()->constrained()->nullOnDelete();
            $table->string('slug')->unique();
            $table->string('icon')->default('hub');
            $table->string('visual')->nullable();
            $table->json('title');
            $table->json('summary')->nullable();
            $table->json('problem')->nullable();
            $table->json('solution')->nullable();
            $table->json('technology')->nullable();
            $table->json('value')->nullable();
            $table->json('approach')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('sectors', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('icon')->default('domain');
            $table->json('name');
            $table->json('summary')->nullable();
            $table->json('challenges')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('case_studies', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->foreignId('sector_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('division_id')->nullable()->constrained()->nullOnDelete();
            // "project" = real client delivery, "concept" = illustrative scenario (never presented as a client reference)
            $table->string('kind')->default('concept');
            $table->string('visual')->nullable();
            $table->json('client')->nullable();
            $table->json('title');
            $table->json('summary')->nullable();
            $table->json('challenge')->nullable();
            $table->json('solution')->nullable();
            $table->json('outcome')->nullable();
            $table->json('metrics')->nullable();
            $table->unsignedSmallInteger('year')->nullable();
            $table->json('seo_title')->nullable();
            $table->json('seo_description')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('ai_solutions', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('icon')->default('smart_toy');
            $table->string('mockup')->default('chat');
            $table->json('title');
            $table->json('problem')->nullable();
            $table->json('steps')->nullable();
            $table->json('outcome')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('category')->default('ai');
            $table->string('author')->nullable();
            $table->json('title');
            $table->json('excerpt')->nullable();
            $table->json('body')->nullable();
            $table->json('seo_title')->nullable();
            $table->json('seo_description')->nullable();
            $table->unsignedSmallInteger('reading_time')->default(5);
            $table->timestamp('published_at')->nullable();
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        foreach (['service', 'capability', 'case_study'] as $owner) {
            Schema::create("{$owner}_technology", function (Blueprint $table) use ($owner) {
                $table->foreignId("{$owner}_id")->constrained(Str::plural($owner))->cascadeOnDelete();
                $table->foreignId('technology_id')->constrained()->cascadeOnDelete();
                $table->primary(["{$owner}_id", 'technology_id']);
            });
        }

        Schema::create('contact_requests', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('company')->nullable();
            $table->string('organization_type')->nullable();
            $table->foreignId('division_id')->nullable()->constrained()->nullOnDelete();
            $table->string('budget')->nullable();
            $table->text('message');
            $table->string('locale', 5)->default('fr');
            $table->string('status')->default('new');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['contact_requests', 'case_study_technology', 'capability_technology', 'service_technology', 'articles',
            'ai_solutions', 'case_studies', 'sectors', 'capabilities', 'services', 'technologies', 'divisions'] as $table) {
            Schema::dropIfExists($table);
        }

        Schema::table('users', fn (Blueprint $table) => $table->dropColumn('is_admin'));
    }
};
