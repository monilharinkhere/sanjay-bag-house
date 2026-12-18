<?php

namespace App\Providers;

use App\Services\SettingsService;
use App\Services\ThemeService;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(SettingsService::class, fn () => new SettingsService);
        $this->app->singleton(ThemeService::class, fn () => new ThemeService);
        $this->app->scoped(\App\Services\CartService::class, fn ($app) => new \App\Services\CartService($app->make(SettingsService::class)));
    }

    public function boot(): void
    {
        // Always emit scheme- & host-agnostic root-relative paths for Vite CSS/JS bundles
        // so assets never fail due to http/https mixed-content behind TLS proxies or offline setups.
        Vite::createAssetPathsUsing(function (string $path): string {
            $base = rtrim(request()->getBaseUrl(), '/');

            return ($base !== '' ? $base : '').'/'.ltrim($path, '/');
        });

        if (! $this->app->runningInConsole()) {
            $req = request();
            $host = strtolower($req->getHost());
            $isLocalHost = in_array($host, ['localhost', '127.0.0.1', '::1', '0.0.0.0'], true)
                || str_ends_with($host, '.local')
                || str_ends_with($host, '.test')
                || str_starts_with($host, '192.168.')
                || str_starts_with($host, '10.');

            if (! $isLocalHost || $req->header('X-Forwarded-Proto') === 'https' || $req->isSecure()) {
                URL::forceScheme('https');
            }

            if ($req->header('Sec-Fetch-Dest') === 'iframe' || str_contains($host, '.e2b.') || str_contains($host, '.arena.')) {
                config([
                    'session.same_site' => 'none',
                    'session.secure' => true,
                ]);
            }
        }

        Paginator::useTailwind();

        Blade::directive('money', function (string $expression) {
            return "<?php echo app(\\App\\Services\\SettingsService::class)->formatMoney({$expression}); ?>";
        });

        Blade::if('adminCan', function (string $permission) {
            $user = Auth::user();

            return $user && $user->hasPermission($permission);
        });

        View::composer('*', function ($view) {
            $settingsService = app(SettingsService::class);
            $themeService = app(ThemeService::class);

            $view->with('settingsService', $settingsService);
            $view->with('siteSettings', $settingsService->all());
            $view->with('activeTheme', $themeService->active());
            $view->with('themeCssVariables', $themeService->cssVariables());
        });

        if (! $this->app->runningInConsole() && ! $this->app->environment('testing')) {
            try {
                if (config('database.default') === 'sqlite' && ! Schema::hasTable('users') && is_file(database_path('starter.sqlite'))) {
                    \Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
                    (new \Database\Seeders\DatabaseSeeder())->run();
                    \App\Support\SchemaAutoUpgrader::markCurrent();
                } else {
                    \App\Support\SchemaAutoUpgrader::ensureUpToDate();
                }

                if (Schema::hasTable('settings')) {
                    $settings = app(SettingsService::class);
                    if ($settings->get('smtp_enabled', false) && $settings->get('smtp_host')) {
                        config([
                            'mail.default' => 'smtp',
                            'mail.mailers.smtp.host' => $settings->get('smtp_host'),
                            'mail.mailers.smtp.port' => (int) $settings->get('smtp_port', 587),
                            'mail.mailers.smtp.encryption' => $settings->get('smtp_encryption', 'tls'),
                            'mail.mailers.smtp.username' => $settings->get('smtp_username'),
                            'mail.mailers.smtp.password' => $settings->get('smtp_password'),
                            'mail.from.address' => $settings->get('mail_from_address', config('mail.from.address')),
                            'mail.from.name' => $settings->get('mail_from_name', $settings->get('store_name')),
                        ]);
                    }
                }
            } catch (\Throwable) {
            }
        }
    }
}
