<?php

declare(strict_types=1);

namespace App\Support;

use App\Services\SettingsService;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;

final class SchemaAutoUpgrader
{
    public const CURRENT_VERSION = '2026_12_02_000060';

    public static function flagFilePath(): string
    {
        return storage_path('framework/schema_version.flag');
    }

    /**
     * Automatically and non-destructively run pending additive migrations once after a GitHub deployment.
     * Uses a file flag so normal requests incur zero database queries.
     */
    public static function ensureUpToDate(): void
    {
        $flagPath = self::flagFilePath();
        if (is_file($flagPath) && trim((string) @file_get_contents($flagPath)) === self::CURRENT_VERSION) {
            return;
        }

        $lockFile = storage_path('framework/schema_upgrade.lock');
        $fp = @fopen($lockFile, 'c+');
        if ($fp && ! @flock($fp, LOCK_EX | LOCK_NB)) {
            @fclose($fp);

            return;
        }

        try {
            if (! Schema::hasTable('migrations')) {
                return;
            }

            Artisan::call('migrate', ['--force' => true]);

            if (app()->bound(SettingsService::class)) {
                app(SettingsService::class)->flush();
            }

            @file_put_contents($flagPath, self::CURRENT_VERSION);
        } catch (\Throwable $e) {
            logger()->warning('SchemaAutoUpgrader skipped automatic migration: '.$e->getMessage());
        } finally {
            if ($fp) {
                @flock($fp, LOCK_UN);
                @fclose($fp);
            }
        }
    }

    public static function markCurrent(): void
    {
        $dir = dirname(self::flagFilePath());
        if (! is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }
        @file_put_contents(self::flagFilePath(), self::CURRENT_VERSION);
    }
}
