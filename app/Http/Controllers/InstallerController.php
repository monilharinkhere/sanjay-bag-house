<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use App\Services\RbacService;
use App\Services\SettingsService;
use App\Services\ThemeService;
use App\Support\InstallerState;
use Database\Seeders\CoreSystemSeeder;
use Database\Seeders\DemoCatalogSeeder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;
use PDO;

class InstallerController extends Controller
{
    public function index(Request $request): View
    {
        $step = max(1, min(7, (int) $request->query('step', 1)));

        $requirements = [
            'PHP >= 8.2 ('.PHP_VERSION.')' => version_compare(PHP_VERSION, '8.2.0', '>='),
            'PDO Extension' => extension_loaded('pdo'),
            'OpenSSL Extension' => extension_loaded('openssl'),
            'Mbstring Extension' => extension_loaded('mbstring'),
            'Tokenizer & XML' => extension_loaded('tokenizer') && extension_loaded('xml'),
            'JSON & Ctype' => extension_loaded('json') && extension_loaded('ctype'),
            'Fileinfo Extension' => extension_loaded('fileinfo'),
            'GD Image Library' => extension_loaded('gd'),
        ];

        $permissions = [
            'storage/app' => is_writable(storage_path('app')),
            'storage/framework' => is_writable(storage_path('framework')),
            'storage/logs' => is_writable(storage_path('logs')),
            'bootstrap/cache' => is_writable(base_path('bootstrap/cache')),
        ];

        $requirementsPassed = ! in_array(false, $requirements, true);
        $permissionsPassed = ! in_array(false, $permissions, true);

        return view('installer.index', compact(
            'step',
            'requirements',
            'permissions',
            'requirementsPassed',
            'permissionsPassed'
        ));
    }

    public function testDatabase(Request $request): JsonResponse
    {
        $driver = $request->input('db_connection', 'mysql');

        try {
            if ($driver === 'sqlite') {
                $sqlitePath = database_path('database.sqlite');
                if (! File::exists($sqlitePath)) {
                    File::put($sqlitePath, '');
                }
                new PDO('sqlite:'.$sqlitePath);

                return response()->json(['ok' => true, 'message' => 'SQLite database file verified and writable.']);
            }

            $host = $request->input('db_host', '127.0.0.1');
            $port = $request->input('db_port', '3306');
            $database = $request->input('db_database', '');
            $username = $request->input('db_username', '');
            $password = (string) $request->input('db_password', '');

            $dsn = "mysql:host={$host};port={$port};dbname={$database};charset=utf8mb4";
            new PDO($dsn, $username, $password, [PDO::ATTR_TIMEOUT => 5, PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            return response()->json(['ok' => true, 'message' => 'MySQL connection verified successfully.']);
        } catch (\Throwable $e) {
            return response()->json(['ok' => false, 'message' => 'Database connection failed: '.$e->getMessage()], 422);
        }
    }

    public function saveEnvironment(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'app_name' => ['required', 'string', 'max:120'],
            'app_url' => ['required', 'url', 'max:190'],
            'db_connection' => ['required', 'in:mysql,sqlite'],
            'db_host' => ['nullable', 'string', 'max:120'],
            'db_port' => ['nullable', 'string', 'max:10'],
            'db_database' => ['nullable', 'string', 'max:120'],
            'db_username' => ['nullable', 'string', 'max:120'],
            'db_password' => ['nullable', 'string', 'max:190'],
        ]);

        if (! app()->environment('testing')) {
            if ($data['db_connection'] === 'sqlite') {
                $sqlitePath = database_path('database.sqlite');
                if (! File::exists($sqlitePath)) {
                    File::put($sqlitePath, '');
                }
            }

            $this->writeEnvValues([
                'APP_NAME' => '"'.addslashes($data['app_name']).'"',
                'APP_URL' => $data['app_url'],
                'APP_ENV' => 'production',
                'APP_DEBUG' => 'false',
                'DB_CONNECTION' => $data['db_connection'],
                'DB_HOST' => $data['db_host'] ?? '127.0.0.1',
                'DB_PORT' => $data['db_port'] ?? '3306',
                'DB_DATABASE' => $data['db_connection'] === 'sqlite' ? database_path('database.sqlite') : ($data['db_database'] ?? ''),
                'DB_USERNAME' => $data['db_username'] ?? '',
                'DB_PASSWORD' => '"'.addslashes((string) ($data['db_password'] ?? '')).'"',
            ]);

            if (empty(config('app.key'))) {
                Artisan::call('key:generate', ['--force' => true]);
            }
        }

        return redirect()->route('install.index', ['step' => 5])->with('success', 'Environment configuration saved.');
    }

    public function runMigrations(): RedirectResponse
    {
        DB::purge();
        Artisan::call('migrate', ['--force' => true]);
        app(CoreSystemSeeder::class)->run();

        if (! File::exists(public_path('storage'))) {
            try {
                Artisan::call('storage:link');
            } catch (\Throwable) {
            }
        }

        return redirect()->route('install.index', ['step' => 6])->with('success', 'All 45+ database tables migrated and core system seeded.');
    }

    public function finalize(Request $request, SettingsService $settings, ThemeService $themes, RbacService $rbac): RedirectResponse
    {
        $data = $request->validate([
            'store_name' => ['required', 'string', 'max:140'],
            'store_tagline' => ['nullable', 'string', 'max:190'],
            'currency_code' => ['required', 'string', 'max:10'],
            'currency_symbol' => ['required', 'string', 'max:10'],
            'admin_name' => ['required', 'string', 'max:140'],
            'admin_email' => ['required', 'email', 'max:190'],
            'admin_password' => ['required', 'string', 'min:8', 'confirmed'],
            'theme_preset' => ['nullable', 'string', 'max:60'],
        ]);

        app(CoreSystemSeeder::class)->run();
        $rbac->syncPermissionsAndRoles();
        $settings->seedDefaults();
        $themes->seedPresets();

        $admin = User::updateOrCreate(
            ['email' => strtolower(trim($data['admin_email']))],
            [
                'name' => $data['admin_name'],
                'password' => $data['admin_password'],
                'is_admin' => true,
                'status' => 'active',
                'email_verified_at' => now(),
            ]
        );

        $superRole = Role::where('slug', 'super-admin')->first();
        if ($superRole) {
            $admin->roles()->sync([$superRole->id]);
        }

        $settings->updateMany([
            'store_name' => $data['store_name'],
            'store_tagline' => $data['store_tagline'] ?? 'Architectural Leather Goods & Fine Travel Carry',
            'currency_code' => strtoupper($data['currency_code']),
            'currency_symbol' => $data['currency_symbol'],
            'store_email' => $admin->email,
        ], $admin->id);

        if (! empty($data['theme_preset'])) {
            $preset = \App\Models\ThemePreset::where('slug', $data['theme_preset'])->first();
            if ($preset) {
                $themes->activate($preset);
            }
        }

        if ($request->boolean('install_demo_data')) {
            app(DemoCatalogSeeder::class)->run();
        }

        InstallerState::markInstalled([
            'store_name' => $data['store_name'],
            'admin_email' => $admin->email,
            'demo_installed' => $request->boolean('install_demo_data'),
        ]);

        if (app()->environment('testing')) {
            config(['app.testing_force_uninstalled' => false]);
        }

        Auth::login($admin);

        return redirect()->route('admin.dashboard')->with('success', 'Welcome to '.$data['store_name'].'! Installation completed and locked securely.');
    }

    private function writeEnvValues(array $pairs): void
    {
        $envPath = base_path('.env');
        if (! File::exists($envPath) && File::exists(base_path('.env.example'))) {
            File::copy(base_path('.env.example'), $envPath);
        }

        $contents = File::exists($envPath) ? File::get($envPath) : '';

        foreach ($pairs as $key => $val) {
            if (preg_match("/^{$key}=.*/m", $contents)) {
                $contents = preg_replace("/^{$key}=.*/m", "{$key}={$val}", $contents);
            } else {
                $contents .= "\n{$key}={$val}";
            }
        }

        File::put($envPath, ltrim($contents)."\n");
    }
}
