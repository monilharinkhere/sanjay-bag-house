<?php

namespace App\Providers;

use App\Services\SettingsService;
use App\Services\ThemeService;
use App\Support\InstallerState;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\View;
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
        if (! $this->app->runningInConsole()) {
            $req = request();
            if (str_ends_with($req->getHost(), '.e2b.app') || $req->header('X-Forwarded-Proto') === 'https') {
                \Illuminate\Support\Facades\URL::forceScheme('https');
                if (str_ends_with($req->getHost(), '.e2b.app')) {
                    config(['session.same_site' => 'none', 'session.secure' => true]);
                }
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

        if (InstallerState::isInstalled()) {
            try {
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
            } catch (\Throwable) {
            }
        }
    }
}
