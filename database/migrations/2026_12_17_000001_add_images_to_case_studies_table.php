<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('case_studies', function (Blueprint $table) {
            // Main image (path relative to the public directory) and screenshot gallery.
            $table->string('cover_image')->nullable()->after('url');
            $table->json('gallery')->nullable()->after('cover_image');
        });
    }

    public function down(): void
    {
        Schema::table('case_studies', fn (Blueprint $table) => $table->dropColumn(['cover_image', 'gallery']));
    }
};
