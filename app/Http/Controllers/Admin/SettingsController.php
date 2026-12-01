<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AuditLogService;
use App\Services\SettingsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function index(SettingsService $settings): View
    {
        return view('admin.settings.index', [
            'values' => $settings->all(),
            'defaults' => SettingsService::defaults(),
        ]);
    }

    public function update(Request $request, SettingsService $settings): RedirectResponse
    {
        $allowedKeys = array_keys(SettingsService::defaults());
        $booleanKeys = collect(SettingsService::defaults())
            ->filter(fn ($meta) => $meta['type'] === 'boolean')
            ->keys()
            ->all();

        $submittedTabKeys = (array) $request->input('_present_booleans', []);
        $updates = [];

        foreach ($allowedKeys as $key) {
            if ($request->has($key)) {
                $val = $request->input($key);
                // Do not overwrite SMTP password with empty string if masked
                if ($key === 'smtp_password' && ($val === '' || $val === '••••••••')) {
                    continue;
                }
                $updates[$key] = $val;
            } elseif (in_array($key, $booleanKeys, true) && in_array($key, $submittedTabKeys, true)) {
                $updates[$key] = false;
            }
        }

        // Handle optional brand logo / favicon file uploads directly
        foreach (['logo_file' => 'logo_path', 'logo_dark_file' => 'logo_dark_path', 'favicon_file' => 'favicon_path'] as $input => $targetKey) {
            if ($request->hasFile($input)) {
                $request->validate([
                    $input => ['file', 'mimes:jpg,jpeg,png,webp,svg,ico', 'max:4096'],
                ]);
                $stored = $request->file($input)->store('branding', 'public');
                $updates[$targetKey] = '/storage/'.$stored;
            }
        }

        $settings->setMany($updates);
        AuditLogService::log('settings.updated', 'settings', 'Updated business configuration settings', null, [
            'keys' => array_keys($updates),
        ]);

        return back()->with('success', 'Business settings saved and immediately reflected across the storefront.');
    }
}
