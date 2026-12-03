<?php

declare(strict_types=1);

/**
 * Generates authentic Hostinger-ready MySQL 8.0 / MariaDB 10.6+ SQL dump files
 * directly from Laravel's MySqlGrammar + seeded reference SQLite databases:
 *   1) database/sql/sanjay_bag_house_hostinger_full.sql  (Core System + Vibrant Demo Catalog)
 *   2) database/sql/sanjay_bag_house_hostinger_clean.sql (Core System Only — Clean Go-Live)
 */

use Database\Seeders\CoreSystemSeeder;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Database\MySqlConnection;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

require __DIR__ . '/../vendor/autoload.php';

$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

$outDir = database_path('sql');
File::ensureDirectoryExists($outDir);

function mysqlEscapeString(string $value): string
{
    return "'" . strtr($value, [
        '\\' => '\\\\',
        "'" => "\\'",
        '"' => '\\"',
        "\x00" => '\\0',
        "\n" => '\\n',
        "\r" => '\\r',
        "\x1a" => '\\Z',
    ]) . "'";
}

/**
 * Compile all migration files into MySQL DDL using Laravel's own MySqlConnection + MySqlGrammar.
 *
 * @return array{ddl: string, tables: array<string, array<string, string>>, migrations: list<string>}
 */
function compileMysqlSchema($app): array
{
    $prevDefault = DB::getDefaultConnection();

    $config = [
        'driver' => 'mysql_dump',
        'database' => 'hostinger_db',
        'prefix' => '',
        'charset' => 'utf8mb4',
        'collation' => 'utf8mb4_unicode_ci',
        'engine' => 'InnoDB',
    ];
    config(['database.connections.mysql_dump' => $config]);

    $conn = new class(fn () => null, 'hostinger_db', '', $config) extends MySqlConnection {
        public function isMaria(): bool
        {
            return false;
        }

        public function getServerVersion(): string
        {
            return '8.0.36';
        }
    };
    $conn->useDefaultSchemaGrammar();
    $conn->useDefaultQueryGrammar();
    $app['db']->extend('mysql_dump', fn () => $conn);

    DB::setDefaultConnection('mysql_dump');

    $migrationFiles = collect(File::files(database_path('migrations')))
        ->sortBy(fn ($f) => $f->getFilename())
        ->values();

    $createBlocks = [];
    $alterStatements = [];
    $tablesMeta = [];
    $migrationNames = [];

    foreach ($migrationFiles as $file) {
        $migrationNames[] = pathinfo($file->getFilename(), PATHINFO_FILENAME);
        $migration = include $file->getPathname();
        $queries = $conn->pretend(fn () => $migration->up());

        foreach ($queries as $q) {
            $sql = trim($q['query']);
            if (preg_match('/^create table `([^`]+)` \((.+)\)/is', $sql, $m)) {
                $table = $m[1];
                $colsRaw = $m[2];
                $colTypes = [];
                foreach (preg_split('/,\s*(?=`)/', $colsRaw) ?: [] as $colDef) {
                    if (preg_match('/^`([^`]+)`\s+([a-z0-9_]+(?:\([^)]+\))?)/i', trim($colDef), $cm)) {
                        $colTypes[$cm[1]] = strtolower($cm[2]);
                    }
                }
                $tablesMeta[$table] = $colTypes;
                $createBlocks[] = "DROP TABLE IF EXISTS `{$table}`;\n{$sql};";
            } else {
                $alterStatements[] = "{$sql};";
            }
        }
    }

    DB::setDefaultConnection($prevDefault);

    $ddl = "-- --------------------------------------------------------\n"
        . "-- Migration Repository Table\n"
        . "-- --------------------------------------------------------\n"
        . "DROP TABLE IF EXISTS `migrations`;\n"
        . "CREATE TABLE `migrations` (\n"
        . "  `id` int unsigned NOT NULL AUTO_INCREMENT PRIMARY KEY,\n"
        . "  `migration` varchar(255) NOT NULL,\n"
        . "  `batch` int NOT NULL\n"
        . ") ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;\n\n"
        . "-- --------------------------------------------------------\n"
        . "-- Core Platform & eCommerce Tables (" . count($tablesMeta) . " tables)\n"
        . "-- --------------------------------------------------------\n"
        . implode("\n\n", $createBlocks) . "\n\n"
        . "-- --------------------------------------------------------\n"
        . "-- Indexes, Unique Constraints & Foreign Keys\n"
        . "-- --------------------------------------------------------\n"
        . implode("\n", $alterStatements) . "\n";

    return [
        'ddl' => $ddl,
        'tables' => $tablesMeta,
        'migrations' => $migrationNames,
    ];
}

function buildSqlDump($app, array $schemaInfo, bool $withDemoData, string $outputPath): int
{
    $tmpSqlite = storage_path('app/tmp_hostinger_export_' . ($withDemoData ? 'full' : 'clean') . '.sqlite');
    if (File::exists($tmpSqlite)) {
        File::delete($tmpSqlite);
    }
    File::put($tmpSqlite, '');

    $prevConn = config('database.default');
    $prevDb = config('database.connections.sqlite.database');

    config([
        'database.default' => 'sqlite',
        'database.connections.sqlite.database' => $tmpSqlite,
    ]);
    DB::purge('sqlite');
    DB::reconnect('sqlite');

    Artisan::call('migrate:fresh', ['--force' => true]);

    if ($withDemoData) {
        (new DatabaseSeeder())->run();
    } else {
        (new CoreSystemSeeder())->run();
        app(\App\Services\BuilderService::class)->seedDefaultHomeLayout();
    }

    $skipDataTables = [
        'sessions',
        'cache',
        'cache_locks',
        'jobs',
        'job_batches',
        'failed_jobs',
        'password_reset_tokens',
    ];

    $label = $withDemoData
        ? 'FULL EDITION (Includes Super Admin, Theme Presets, Builder Layout & Vibrant Demo Catalog)'
        : 'CLEAN GO-LIVE EDITION (Includes Super Admin, Theme Presets, Builder Layout & Menus — Zero Demo Products/Orders)';

    $lines = [];
    $lines[] = "-- ==========================================================================";
    $lines[] = "-- Sanjay Bag House — Hostinger MySQL 8.0 / MariaDB 10.6+ Database Dump";
    $lines[] = "-- Edition: {$label}";
    $lines[] = "-- Default Admin Login: admin@sanjaybaghouse.com / Admin@12345";
    $lines[] = "-- Import directly via Hostinger hPanel -> Databases -> phpMyAdmin -> Import";
    $lines[] = "-- ==========================================================================";
    $lines[] = "";
    $lines[] = "SET SQL_MODE = \"NO_AUTO_VALUE_ON_ZERO\";";
    $lines[] = "START TRANSACTION;";
    $lines[] = "SET time_zone = \"+00:00\";";
    $lines[] = "SET NAMES utf8mb4;";
    $lines[] = "SET FOREIGN_KEY_CHECKS = 0;";
    $lines[] = "";
    $lines[] = $schemaInfo['ddl'];
    $lines[] = "-- --------------------------------------------------------";
    $lines[] = "-- Recorded Laravel Migrations";
    $lines[] = "-- --------------------------------------------------------";

    $migRows = [];
    foreach ($schemaInfo['migrations'] as $idx => $migName) {
        $id = $idx + 1;
        $migRows[] = "({$id}, " . mysqlEscapeString($migName) . ", 1)";
    }
    $lines[] = "INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES\n" . implode(",\n", $migRows) . ";\n";

    $totalRows = count($migRows);

    foreach ($schemaInfo['tables'] as $table => $colTypes) {
        if (in_array($table, $skipDataTables, true)) {
            continue;
        }

        $rows = DB::connection('sqlite')->table($table)->get();
        if ($rows->isEmpty()) {
            continue;
        }

        $columns = array_keys((array) $rows->first());
        $quotedCols = implode(', ', array_map(fn ($c) => "`{$c}`", $columns));

        $lines[] = "-- --------------------------------------------------------";
        $lines[] = "-- Data for table `{$table}` (" . $rows->count() . " rows)";
        $lines[] = "-- --------------------------------------------------------";

        foreach ($rows->chunk(100) as $chunk) {
            $valueTuples = [];
            foreach ($chunk as $rowObj) {
                $row = (array) $rowObj;
                $formatted = [];
                foreach ($columns as $col) {
                    $val = $row[$col] ?? null;
                    if ($table === 'payment_methods' && $col === 'config') {
                        $val = null; // Avoid APP_KEY-bound ciphertext in portable SQL dumps
                    }
                    $type = $colTypes[$col] ?? 'varchar';

                    if ($val === null) {
                        $formatted[] = 'NULL';
                    } elseif (str_starts_with($type, 'tinyint(1)')) {
                        $formatted[] = ((int) (bool) $val);
                    } elseif (preg_match('/^(bigint|int|mediumint|smallint|tinyint)\b/', $type)) {
                        $formatted[] = (string) ((int) $val);
                    } elseif ($type === 'json') {
                        $jsonStr = is_string($val) ? $val : json_encode($val, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
                        $formatted[] = mysqlEscapeString((string) $jsonStr);
                    } else {
                        $formatted[] = mysqlEscapeString((string) $val);
                    }
                }
                $valueTuples[] = '(' . implode(', ', $formatted) . ')';
                $totalRows++;
            }

            $lines[] = "INSERT INTO `{$table}` ({$quotedCols}) VALUES\n" . implode(",\n", $valueTuples) . ";\n";
        }
    }

    $lines[] = "SET FOREIGN_KEY_CHECKS = 1;";
    $lines[] = "COMMIT;";
    $lines[] = "";

    File::put($outputPath, implode("\n", $lines));

    // Restore original DB connection
    config([
        'database.default' => $prevConn,
        'database.connections.sqlite.database' => $prevDb,
    ]);
    DB::purge('sqlite');
    DB::reconnect('sqlite');
    File::delete($tmpSqlite);

    return $totalRows;
}

$schemaInfo = compileMysqlSchema($app);

$fullPath = $outDir . '/sanjay_bag_house_hostinger_full.sql';
$cleanPath = $outDir . '/sanjay_bag_house_hostinger_clean.sql';

$fullRows = buildSqlDump($app, $schemaInfo, true, $fullPath);
$cleanRows = buildSqlDump($app, $schemaInfo, false, $cleanPath);

echo "Generated FULL SQL:  {$fullPath} (" . number_format(filesize($fullPath)) . " bytes, {$fullRows} rows across " . count($schemaInfo['tables']) . " tables)\n";
echo "Generated CLEAN SQL: {$cleanPath} (" . number_format(filesize($cleanPath)) . " bytes, {$cleanRows} rows across " . count($schemaInfo['tables']) . " tables)\n";
