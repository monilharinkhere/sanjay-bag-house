<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AuditLogService;
use App\Services\MediaService;
use App\Services\SettingsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function index(Request $request, SettingsService $settings): View
    {
        $requestedTab = (string) $request->query('tab', 'general');
        $validTabs = ['general', 'footer_credit', 'contact', 'currency_tax', 'invoice_checkout', 'smtp_social', 'maintenance'];

        return view('admin.settings.index', [
            'values' => $settings->all(),
            'defaults' => SettingsService::defaults(),
            'activeTab' => in_array($requestedTab, $validTabs, true) ? $requestedTab : 'general',
        ]);
    }

    public function update(Request $request, SettingsService $settings): RedirectResponse
    {
        $request->validate([
            'store_email' => ['nullable', 'email', 'max:180'],
            'default_tax_rate' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'reduced_tax_rate' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'free_shipping_threshold' => ['nullable', 'numeric', 'min:0'],
            'min_order_amount' => ['nullable', 'numeric', 'min:0'],
            'developer_credit_prefix' => ['nullable', 'string', 'max:120'],
            'developer_credit_name' => ['nullable', 'string', 'max:140'],
            'developer_credit_url' => ['nullable', 'url:http,https', 'max:255'],
            'developer_credit_custom_note' => ['nullable', 'string', 'max:180'],
            'developer_credit_year' => ['nullable', 'string', 'max:20'],
            'developer_credit_alignment' => ['nullable', 'in:left,center,right,split'],
            'developer_credit_visibility' => ['nullable', 'in:all_pages,homepage_only'],
            'developer_credit_text_color' => ['nullable', 'regex:/^#([A-Fa-f0-9]{3}|[A-Fa-f0-9]{6})$/'],
            'developer_credit_hover_color' => ['nullable', 'regex:/^#([A-Fa-f0-9]{3}|[A-Fa-f0-9]{6})$/'],
            'developer_credit_logo_path' => ['nullable', 'string', 'max:255'],
        ], [
            'developer_credit_url.url' => 'Developer credit URL must be a valid http:// or https:// web address.',
            'developer_credit_text_color.regex' => 'Developer credit text color must be a valid hex code (e.g. #88968A).',
            'developer_credit_hover_color.regex' => 'Developer credit hover color must be a valid hex code (e.g. #F2F1EC).',
        ]);

        $allowedKeys = array_keys(SettingsService::defaults());
        $booleanKeys = collect(SettingsService::defaults())
            ->filter(fn ($meta) => $meta['type'] === 'boolean')
            ->keys()
            ->all();

        $plainTextSanitizedKeys = [
            'developer_credit_prefix',
            'developer_credit_name',
            'developer_credit_custom_note',
            'developer_credit_year',
        ];

        $submittedTabKeys = (array) $request->input('_present_booleans', []);
        $updates = [];

        foreach ($allowedKeys as $key) {
            if ($request->has($key)) {
                $val = $request->input($key);
                // Do not overwrite SMTP password with empty string if masked
                if ($key === 'smtp_password' && ($val === '' || $val === '••••••••')) {
                    continue;
                }
                if (in_array($key, $plainTextSanitizedKeys, true) && is_string($val)) {
                    $val = trim(strip_tags($val));
                }
                $updates[$key] = $val;
            } elseif (in_array($key, $booleanKeys, true) && in_array($key, $submittedTabKeys, true)) {
                $updates[$key] = false;
            }
        }

        if ($request->boolean('remove_developer_credit_logo')) {
            $updates['developer_credit_logo_path'] = '';
        }

        // Handle optional brand logo, favicon, and developer credit badge uploads safely
        $fileMap = [
            'logo_file' => 'logo_path',
            'logo_dark_file' => 'logo_dark_path',
            'favicon_file' => 'favicon_path',
            'developer_credit_logo_file' => 'developer_credit_logo_path',
        ];

        foreach ($fileMap as $input => $targetKey) {
            if ($request->hasFile($input)) {
                $request->validate([
                    $input => ['file', 'mimes:jpg,jpeg,png,webp,svg,ico', 'max:4096'],
                ]);

                $uploaded = $request->file($input);
                $mime = strtolower((string) ($uploaded->getMimeType() ?: $uploaded->getClientMimeType()));
                $safeExt = MediaService::MIME_TO_SAFE_EXT[$mime] ?? strtolower((string) $uploaded->extension() ?: 'png');
                if (! in_array($safeExt, ['jpg', 'jpeg', 'png', 'webp', 'svg', 'ico'], true)) {
                    $safeExt = 'png';
                }

                $fileName = Str::slug(pathinfo($uploaded->getClientOriginalName(), PATHINFO_FILENAME) ?: 'brand').'-'.Str::lower(Str::random(6)).'.'.$safeExt;
                $stored = $uploaded->storeAs('branding', $fileName, 'public');

                if ($safeExt === 'svg') {
                    $diskPath = Storage::disk('public')->path($stored);
                    if (is_file($diskPath)) {
                        file_put_contents($diskPath, MediaService::sanitizeSvgContent((string) file_get_contents($diskPath)));
                    }
                }

                $updates[$targetKey] = '/storage/'.$stored;
            }
        }

        $settings->setMany($updates);
        AuditLogService::log('settings.updated', 'settings', 'Updated business & website configuration settings', null, [
            'keys' => array_keys($updates),
        ]);

        $activeTab = (string) $request->input('_active_tab', 'general');

        return redirect()
            ->route('admin.settings.index', ['tab' => $activeTab])
            ->with('success', 'Website configuration saved and immediately reflected across the storefront.');
    }

    public function resetDeveloperCredit(SettingsService $settings): RedirectResponse
    {
        $settings->resetDeveloperCredit();

        AuditLogService::log('settings.developer_credit_reset', 'settings', 'Reset footer developer credit settings to defaults');

        return redirect()
            ->route('admin.settings.index', ['tab' => 'footer_credit'])
            ->with('success', 'Developer credit settings have been restored to factory defaults.');
    }
}
