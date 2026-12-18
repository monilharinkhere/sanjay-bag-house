<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SystemBackup;
use App\Services\AuditLogService;
use App\Services\MaintenanceService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class MaintenanceController extends Controller
{
    public function index(MaintenanceService $maintenance): View
    {
        $health = $maintenance->healthReport();
        $backups = SystemBackup::orderByDesc('id')->take(25)->get();

        $logPath = storage_path('logs/laravel.log');
        $logTail = File::exists($logPath)
            ? implode("\n", array_slice(explode("\n", File::get($logPath)), -60))
            : 'Application log is clean.';

        return view('admin.maintenance.index', compact('health', 'backups', 'logTail'));
    }

    public function createBackup(Request $request, MaintenanceService $maintenance, AuditLogService $audit): RedirectResponse
    {
        $backup = $maintenance->createDatabaseBackup($request->input('notes'));
        $audit->record('backup.created', 'backups', "Created DB snapshot {$backup->file_name} ({$backup->rows_count} rows)", $backup);

        return back()->with('success', "Database backup '{$backup->file_name}' created ({$backup->tables_count} tables, {$backup->rows_count} rows).");
    }

    public function downloadBackup(SystemBackup $backup): BinaryFileResponse
    {
        $fullPath = storage_path('app/'.$backup->storage_path);
        abort_unless(File::exists($fullPath), 404);

        return response()->download($fullPath, $backup->file_name);
    }

    public function destroyBackup(SystemBackup $backup): RedirectResponse
    {
        $fullPath = storage_path('app/'.$backup->storage_path);
        if (File::exists($fullPath)) {
            File::delete($fullPath);
        }
        $backup->delete();

        return back()->with('success', 'Backup archive deleted.');
    }

    public function clearCaches(MaintenanceService $maintenance, AuditLogService $audit): RedirectResponse
    {
        $maintenance->clearCaches();
        $audit->record('system.cache_cleared', 'settings', 'Cleared application, view, route, and theme caches');

        return back()->with('success', 'All application, route, view, setting, and theme caches cleared.');
    }

    public function installDemo(MaintenanceService $maintenance, AuditLogService $audit): RedirectResponse
    {
        $maintenance->installDemoData();
        $audit->record('system.demo_installed', 'backups', 'Installed Sanjay Bag House showcase demo catalog');

        return back()->with('success', 'Sanjay Bag House luxury demo catalog, homepage sections, and sample orders installed.');
    }

    public function purgeDemo(MaintenanceService $maintenance, AuditLogService $audit): RedirectResponse
    {
        $counts = $maintenance->purgeDemoData();
        $total = array_sum($counts);
        $audit->record('system.demo_purged', 'backups', "Purged {$total} demo records", null, $counts);

        return back()->with('success', "Purged {$total} demo records cleanly while preserving your store settings and real data.");
    }
}
