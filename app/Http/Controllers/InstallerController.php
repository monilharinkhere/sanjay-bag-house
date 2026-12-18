<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use App\Services\SettingsService;
use App\Support\InstallerState;
use App\Support\SchemaAutoUpgrader;
use Database\Seeders\CoreSystemSeeder;
use Database\Seeders\DemoCatalogSeeder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;
use PDO;

class InstallerController extends Controller
{
    public function index(): View
    {
        $this->ensureNotLocked();

        return view('installer.index', [
            'checks' => InstallerState::environmentChecks(),
            'defaults' => [
                'store_name' => config('app.name', 'Sanjay Bag House'),
                'app_url' => request()->getSchemeAndHttpHost(),
                'db_connection' => config('database.default', 'mysql'),
                'db_host' => config('database.connections.mysql.host', '127.0.0.1'),
                'db_port' => config('database.connections.mysql.port', '3306'),
                'db_database' => config('database.connections.mysql.database', ''),
                'db_username' => config('database.connections.mysql.username', ''),
            ],
        ]);
    }

    public function testDatabase(Request $request): JsonResponse
    {
        $this->ensureNotLocked();

        $data = $request->validate([
            'db_connection' => ['required', 'in:mysql,sqlite'],
            'db_host' => ['nullable', 'string', 'max:190'],
            'db_port' => ['nullable', 'integer', 'min:1', 'max:65535'],
            'db_database' => ['nullable', 'string', 'max:190'],
            'db_username' => ['nullable', 'string', 'max:190'],
            'db_password' => ['nullable', 'string', 'max:190'],
        ]);

        try {
            $this->verifyPdoConnection($data);

            return response()->json([
                'ok' => true,
                'message' => $data['db_connection'] === 'mysql'
                    ? 'MySQL connection verified successfully.'
                    : 'Embedded SQLite database is writable and ready.',
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'ok' => false,
                'message' => 'Database connection failed: '.$e->getMessage(),
            ], 422);
        }
    }

    public function install(Request $request, SettingsService $settings): RedirectResponse
    {
        $this->ensureNotLocked();

        $checks = InstallerState::environmentChecks();
        if (! $checks['php_ok'] || ! $checks['extensions_ok'] || ! $checks['permissions_ok']) {
            return back()->withInput()->with('error', 'Server environment requirements are not met. Please resolve highlighted checks before installing.');
        }

        $data = $request->validate([
            'store_name' => ['required', 'string', 'max:140'],
            'store_email' => ['required', 'email', 'max:180'],
            'app_url' => ['required', 'url:http,https', 'max:255'],
            'db_connection' => ['required', 'in:mysql,sqlite'],
            'db_host' => ['required_if:db_connection,mysql', 'nullable', 'string', 'max:190'],
            'db_port' => ['nullable', 'integer', 'min:1', 'max:65535'],
            'db_database' => ['required_if:db_connection,mysql', 'nullable', 'string', 'max:190'],
            'db_username' => ['required_if:db_connection,mysql', 'nullable', 'string', 'max:190'],
            'db_password' => ['nullable', 'string', 'max:190'],
            'admin_name' => ['required', 'string', 'max:120'],
            'admin_email' => ['required', 'email', 'max:180'],
            'admin_password' => ['required', 'confirmed', Password::min(8)],
            'install_demo_data' => ['nullable', 'boolean'],
        ]);

        try {
            $this->verifyPdoConnection($data);
        } catch (\Throwable $e) {
            return back()->withInput()->with('error', 'Database connection failed: '.$e->getMessage());
        }

        // Write production-safe .env updates when not running inside automated PHPUnit tests
        if (! app()->environment('testing')) {
            $envUpdates = [
                'APP_NAME' => $data['store_name'],
                'APP_ENV' => 'production',
                'APP_DEBUG' => 'false',
                'APP_URL' => rtrim($data['app_url'], '/'),
                'DB_CONNECTION' => $data['db_connection'],
            ];

            if ($data['db_connection'] === 'mysql') {
                $envUpdates['DB_HOST'] = $data['db_host'] ?? '127.0.0.1';
                $envUpdates['DB_PORT'] = (string) ($data['db_port'] ?? 3306);
                $envUpdates['DB_DATABASE'] = (string) $data['db_database'];
                $envUpdates['DB_USERNAME'] = (string) $data['db_username'];
                $envUpdates['DB_PASSWORD'] = (string) ($data['db_password'] ?? '');
            } else {
                $sqliteFile = database_path('database.sqlite');
                if (! is_file($sqliteFile)) {
                    @touch($sqliteFile);
                }
                $envUpdates['DB_DATABASE'] = $sqliteFile;
            }

            $this->writeEnvironmentVariables($envUpdates);

            if (empty(config('app.key'))) {
                Artisan::call('key:generate', ['--force' => true]);
            }

            if ($data['db_connection'] === 'mysql') {
                config([
                    'database.default' => 'mysql',
                    'database.connections.mysql.host' => $data['db_host'] ?? '127.0.0.1',
                    'database.connections.mysql.port' => (string) ($data['db_port'] ?? 3306),
                    'database.connections.mysql.database' => $data['db_database'],
                    'database.connections.mysql.username' => $data['db_username'],
                    'database.connections.mysql.password' => $data['db_password'] ?? '',
                ]);
                DB::purge('mysql');
            } else {
                config([
                    'database.default' => 'sqlite',
                    'database.connections.sqlite.database' => database_path('database.sqlite'),
                ]);
                DB::purge('sqlite');
            }
        }

        // Execute non-destructive migrations & essential zero-demo system seeding
        Artisan::call('migrate', ['--force' => true]);
        (new CoreSystemSeeder)->run();

        // Provision initial Super Administrator account cleanly
        $admin = User::updateOrCreate(
            ['email' => strtolower(trim($data['admin_email']))],
            [
                'name' => trim($data['admin_name']),
                'password' => $data['admin_password'],
                'is_admin' => true,
                'status' => 'active',
                'email_verified_at' => now(),
            ]
        );

        $superRole = Role::where('slug', 'super-admin')->first();
        if ($superRole) {
            $admin->roles()->syncWithoutDetaching([$superRole->id]);
        }

        // Remove default fallback seeder admin if a custom admin email was chosen
        if (strtolower(trim($data['admin_email'])) !== 'admin@sanjaybaghouse.com') {
            User::where('email', 'admin@sanjaybaghouse.com')->whereDoesntHave('orders')->delete();
        }

        $settings->setMany([
            'store_name' => trim($data['store_name']),
            'store_email' => strtolower(trim($data['store_email'])),
            'mail_from_name' => trim($data['store_name']),
            'mail_from_address' => strtolower(trim($data['store_email'])),
        ]);

        if ($request->boolean('install_demo_data')) {
            (new DemoCatalogSeeder)->run();
        }

        SchemaAutoUpgrader::markCurrent();
        InstallerState::markInstalled([
            'store_name' => trim($data['store_name']),
            'db_connection' => $data['db_connection'],
            'with_demo_data' => $request->boolean('install_demo_data'),
        ]);

        Auth::login($admin);
        $request->session()->regenerate();
        $request->session()->put('admin_2fa_verified', true);

        return redirect()->route('admin.dashboard')->with('success', 'Installation complete and installer locked for production security.');
    }

    private function ensureNotLocked(): void
    {
        if (InstallerState::isInstalled()) {
            abort(403, 'Application installation is already complete and permanently locked.');
        }
    }

    private function verifyPdoConnection(array $data): void
    {
        if ($data['db_connection'] === 'sqlite') {
            $sqlitePath = config('database.connections.sqlite.database') ?: database_path('database.sqlite');
            if ($sqlitePath !== ':memory:') {
                $dir = dirname($sqlitePath);
                if (! is_dir($dir)) {
                    @mkdir($dir, 0775, true);
                }
                if (! is_file($sqlitePath)) {
                    @touch($sqlitePath);
                }
            }
            new PDO('sqlite:'.$sqlitePath, null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            return;
        }

        $host = $data['db_host'] ?? '127.0.0.1';
        $port = (int) ($data['db_port'] ?? 3306);
        $db = $data['db_database'] ?? '';
        $dsn = "mysql:host={$host};port={$port};dbname={$db};charset=utf8mb4";

        new PDO($dsn, (string) ($data['db_username'] ?? ''), (string) ($data['db_password'] ?? ''), [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_TIMEOUT => 5,
        ]);
    }

    private function writeEnvironmentVariables(array $pairs): void
    {
        $envPath = base_path('.env');
        $content = is_file($envPath)
            ? (string) file_get_contents($envPath)
            : (is_file(base_path('.env.example')) ? (string) file_get_contents(base_path('.env.example')) : '');

        foreach ($pairs as $key => $rawValue) {
            $cleanVal = str_replace(["\r", "\n"], '', (string) $rawValue);
            $formatted = (preg_match('/[\s#"\'=]/', $cleanVal) || $cleanVal === '')
                ? '"'.addcslashes($cleanVal, '"\\').'"'
                : $cleanVal;

            if (preg_match("/^#?\s*{$key}=.*/m", $content)) {
                $content = (string) preg_replace("/^#?\s*{$key}=.*/m", "{$key}={$formatted}", $content, 1);
            } else {
                $content = rtrim($content)."\n{$key}={$formatted}\n";
            }
        }

        file_put_contents($envPath, $content);
    }
}
