<?php

namespace App\Support;

use Database\Seeders\CatalogSeeder;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;

/**
 * Applies a new version of the site after its files were uploaded over an existing install:
 * runs the pending migrations and refreshes the catalog (services, projects, articles…).
 * Contact requests and admin accounts are never touched.
 */
class SiteUpdate
{
    public static function version(): string
    {
        $files = collect(File::allFiles(database_path('seeders')))
            ->merge(File::allFiles(database_path('migrations')))
            ->sortBy(fn ($file) => $file->getRelativePathname());

        return md5($files->map(fn ($file) => $file->getRelativePathname().':'.md5_file($file->getPathname()))->implode('|'));
    }

    public static function installedVersion(): ?string
    {
        $path = self::stampPath();

        return is_file($path) ? trim((string) file_get_contents($path)) : null;
    }

    public static function pending(): bool
    {
        return self::installedVersion() !== self::version();
    }

    public static function apply(): void
    {
        Artisan::call('migrate', ['--force' => true]);
        Artisan::call('db:seed', ['--class' => CatalogSeeder::class, '--force' => true]);
        Artisan::call('view:clear');
        self::markInstalled();
    }

    public static function markInstalled(): void
    {
        File::ensureDirectoryExists(dirname(self::stampPath()));
        file_put_contents(self::stampPath(), self::version());
    }

    private static function stampPath(): string
    {
        return storage_path('app/site-version');
    }
}
