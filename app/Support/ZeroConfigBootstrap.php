<?php

declare(strict_types=1);

namespace App\Support;

/**
 * Zero-Configuration Deployment Bootstrapper.
 *
 * Ensures the platform runs immediately when extracted onto Hostinger Shared/Cloud Hosting,
 * cPanel, XAMPP, or `php -S localhost:8000` — with zero `.env` creation, zero MySQL setup,
 * zero Composer/NPM commands, and zero SSH access required.
 */
final class ZeroConfigBootstrap
{
    public static function prepare(string $basePath): void
    {
        self::ensureWritableDirectories($basePath);
        self::clearStaleCompiledCachesIfMoved($basePath);

        $isTesting = ($_ENV['APP_ENV'] ?? $_SERVER['APP_ENV'] ?? getenv('APP_ENV') ?: null) === 'testing';
        if ($isTesting) {
            return;
        }

        self::ensureEnvironmentFile($basePath);
        self::ensureEmbeddedSqliteDatabase($basePath);
    }

    private static function ensureWritableDirectories(string $basePath): void
    {
        $directories = [
            $basePath.'/storage/app/public',
            $basePath.'/storage/app/private',
            $basePath.'/storage/app/backups',
            $basePath.'/storage/framework/cache/data',
            $basePath.'/storage/framework/sessions',
            $basePath.'/storage/framework/views',
            $basePath.'/storage/logs',
            $basePath.'/bootstrap/cache',
            $basePath.'/database',
        ];

        foreach ($directories as $dir) {
            if (! is_dir($dir)) {
                @mkdir($dir, 0775, true);
            }
        }

        // Automatically link public/storage -> ../storage/app/public (repairing broken/foreign symlinks after migration)
        $publicStorage = $basePath.'/public/storage';
        $targetStorage = $basePath.'/storage/app/public';
        if (is_link($publicStorage)) {
            $resolvedLink = @realpath($publicStorage);
            $resolvedTarget = @realpath($targetStorage);
            if ($resolvedLink === false || ($resolvedTarget !== false && $resolvedLink !== $resolvedTarget)) {
                @unlink($publicStorage);
            }
        }
        if (! file_exists($publicStorage) && ! is_link($publicStorage) && is_dir($targetStorage) && function_exists('symlink')) {
            @symlink('../storage/app/public', $publicStorage);
        }
    }

    /**
     * If the project folder was moved or extracted to a new server path (e.g. Hostinger public_html),
     * automatically invalidate any cached config/route PHP files referencing the old path.
     */
    private static function clearStaleCompiledCachesIfMoved(string $basePath): void
    {
        $markerFile = $basePath.'/storage/framework/boot_path.marker';
        $previousPath = is_file($markerFile) ? trim((string) @file_get_contents($markerFile)) : null;

        if ($previousPath !== $basePath) {
            foreach (glob($basePath.'/bootstrap/cache/*.php') ?: [] as $cacheFile) {
                @unlink($cacheFile);
            }
            @file_put_contents($markerFile, $basePath);
        }
    }

    private static function ensureEnvironmentFile(string $basePath): void
    {
        $envFile = $basePath.'/.env';

        if (! is_file($envFile)) {
            $appKey = 'base64:'.base64_encode(random_bytes(32));
            $defaultEnv = implode("\n", [
                'APP_NAME="Sanjay Bag House"',
                'APP_ENV=production',
                "APP_KEY={$appKey}",
                'APP_DEBUG=false',
                'APP_URL=http://localhost',
                'APP_TIMEZONE=Asia/Kolkata',
                '',
                'DB_CONNECTION=sqlite',
                '',
                'SESSION_DRIVER=file',
                'SESSION_LIFETIME=120',
                'CACHE_STORE=file',
                'QUEUE_CONNECTION=sync',
                'FILESYSTEM_DISK=public',
                '',
                'LOG_CHANNEL=daily',
                'LOG_LEVEL=warning',
                'MAIL_MAILER=log',
                '',
            ]);

            @file_put_contents($envFile, $defaultEnv);

            return;
        }

        $contents = (string) @file_get_contents($envFile);
        if (! preg_match('/^APP_KEY=base64:\S+/m', $contents)) {
            $appKey = 'base64:'.base64_encode(random_bytes(32));
            if (preg_match('/^APP_KEY=.*$/m', $contents)) {
                $contents = (string) preg_replace('/^APP_KEY=.*$/m', "APP_KEY={$appKey}", $contents, 1);
            } else {
                $contents = "APP_KEY={$appKey}\n".$contents;
            }
            @file_put_contents($envFile, $contents);
        }
    }

    private static function ensureEmbeddedSqliteDatabase(string $basePath): void
    {
        $envFile = $basePath.'/.env';
        if (is_file($envFile)) {
            $envContent = (string) @file_get_contents($envFile);
            if (preg_match('/^DB_CONNECTION=(?!sqlite)\S+/mi', $envContent)) {
                return; // Respect custom external DB configuration if user explicitly opted out of SQLite
            }
        }

        $liveSqlite = $basePath.'/database/database.sqlite';
        $starterSqlite = $basePath.'/database/starter.sqlite';

        if (! is_file($liveSqlite) || filesize($liveSqlite) === 0) {
            if (is_file($starterSqlite) && filesize($starterSqlite) > 0) {
                @copy($starterSqlite, $liveSqlite);
                @chmod($liveSqlite, 0664);
            } else {
                @touch($liveSqlite);
                @chmod($liveSqlite, 0664);
            }
        }
    }
}
