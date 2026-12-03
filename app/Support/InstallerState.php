<?php

declare(strict_types=1);

namespace App\Support;

use App\Models\User;
use Illuminate\Support\Facades\Schema;

final class InstallerState
{
    public static function lockFilePath(): string
    {
        return storage_path('installed.lock');
    }

    /**
     * Determine whether the application has already been installed.
     * Returns true if the explicit lock file exists OR if the `users` table already contains an administrator.
     */
    public static function isInstalled(): bool
    {
        if (is_file(self::lockFilePath())) {
            return true;
        }

        try {
            if (Schema::hasTable('users') && User::where('is_admin', true)->exists()) {
                return true;
            }
        } catch (\Throwable) {
            return false;
        }

        return false;
    }

    public static function markInstalled(array $meta = []): void
    {
        $dir = dirname(self::lockFilePath());
        if (! is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }

        $payload = array_merge([
            'installed_at' => now()->toIso8601String(),
            'php_version' => PHP_VERSION,
            'schema_version' => SchemaAutoUpgrader::CURRENT_VERSION,
        ], $meta);

        @file_put_contents(self::lockFilePath(), json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
    }

    public static function environmentChecks(): array
    {
        $phpOk = version_compare(PHP_VERSION, '8.2.0', '>=');

        $requiredExtensions = ['pdo', 'mbstring', 'openssl', 'tokenizer', 'xml', 'ctype', 'json', 'fileinfo'];
        $extensions = [];
        foreach ($requiredExtensions as $ext) {
            $extensions[$ext] = extension_loaded($ext);
        }

        $hasDbDriver = extension_loaded('pdo_mysql') || extension_loaded('pdo_sqlite');
        $extensions['pdo_mysql_or_sqlite'] = $hasDbDriver;

        $writableTargets = [
            'storage' => storage_path(),
            'storage/app/public' => storage_path('app/public'),
            'storage/framework' => storage_path('framework'),
            'storage/logs' => storage_path('logs'),
            'bootstrap/cache' => base_path('bootstrap/cache'),
        ];

        $permissions = [];
        foreach ($writableTargets as $label => $path) {
            if (! is_dir($path)) {
                @mkdir($path, 0775, true);
            }
            $permissions[$label] = is_dir($path) && is_writable($path);
        }

        $manifestExists = is_file(public_path('build/manifest.json'));
        $envExists = is_file(base_path('.env')) || is_writable(base_path());
        $appKeyReady = ! empty(config('app.key'));

        $allExtensionsOk = ! in_array(false, $extensions, true);
        $allPermissionsOk = ! in_array(false, $permissions, true);

        return [
            'php_version' => PHP_VERSION,
            'php_ok' => $phpOk,
            'extensions' => $extensions,
            'extensions_ok' => $allExtensionsOk,
            'permissions' => $permissions,
            'permissions_ok' => $allPermissionsOk,
            'frontend_assets_ok' => $manifestExists,
            'env_ok' => $envExists,
            'app_key_ok' => $appKeyReady,
            'all_passed' => $phpOk && $allExtensionsOk && $allPermissionsOk && $manifestExists && $envExists,
        ];
    }
}
