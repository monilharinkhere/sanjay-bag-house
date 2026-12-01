<?php

namespace App\Support;

class InstallerState
{
    public static function lockFilePath(): string
    {
        return storage_path('installed.lock');
    }

    public static function isInstalled(): bool
    {
        if (app()->environment('testing') && config('app.testing_force_uninstalled') === true) {
            return false;
        }

        if (app()->environment('testing')) {
            return true;
        }

        if (file_exists(self::lockFilePath())) {
            return true;
        }

        return filter_var(env('APP_INSTALLED', false), FILTER_VALIDATE_BOOLEAN);
    }

    public static function markInstalled(array $metadata = []): void
    {
        $payload = array_merge([
            'installed_at' => now()->toIso8601String(),
            'php_version' => PHP_VERSION,
            'laravel_version' => app()->version(),
        ], $metadata);

        file_put_contents(self::lockFilePath(), json_encode($payload, JSON_PRETTY_PRINT));
    }
}
