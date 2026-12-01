<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ThemePreset;
use App\Services\AuditLogService;
use App\Services\ThemeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ThemeController extends Controller
{
    public function index(ThemeService $themeService): View
    {
        $themeService->seedPresets();
        $presets = ThemePreset::orderByDesc('is_system')->orderBy('id')->get();
        $activePreset = ThemePreset::where('is_active', true)->first() ?? $presets->first();

        return view('admin.theme.index', [
            'presets' => $presets,
            'activePreset' => $activePreset,
            'tokens' => array_replace($themeService->defaultTokens(), $activePreset?->tokens ?? []),
        ]);
    }

    public function activate(ThemePreset $themePreset, ThemeService $themeService): RedirectResponse
    {
        $themeService->activate($themePreset);
        AuditLogService::log('theme.activated', 'theme', "Activated theme preset '{$themePreset->name}'", $themePreset);

        return back()->with('success', "Theme switched to '{$themePreset->name}'. All catalog, orders, and content remain intact.");
    }

    public function updateTokens(Request $request, ThemePreset $themePreset, ThemeService $themeService): RedirectResponse
    {
        $allowedKeys = array_keys($themeService->defaultTokens());
        $incoming = $request->only($allowedKeys);

        $tokens = array_replace($themeService->defaultTokens(), $themePreset->tokens ?? []);
        foreach ($incoming as $k => $v) {
            if ($v !== null && $v !== '') {
                $tokens[$k] = $v;
            }
        }
        $tokens['sticky_header'] = $request->boolean('sticky_header', (bool) ($tokens['sticky_header'] ?? true));

        $themePreset->update([
            'tokens' => $tokens,
            'custom_css' => $request->input('custom_css'),
        ]);
        $themeService->flush();

        AuditLogService::log('theme.customized', 'theme', "Updated design tokens for '{$themePreset->name}'", $themePreset);

        return back()->with('success', "Theme tokens & custom CSS saved for '{$themePreset->name}'.");
    }

    public function duplicatePreset(Request $request, ThemePreset $themePreset, ThemeService $themeService): RedirectResponse
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:100']]);
        $slug = Str::slug($data['name']).'-'.Str::lower(Str::random(4));

        $copy = ThemePreset::create([
            'name' => $data['name'],
            'slug' => $slug,
            'description' => 'Custom preset cloned from '.$themePreset->name,
            'is_system' => false,
            'is_active' => false,
            'tokens' => $themePreset->tokens,
            'custom_css' => $themePreset->custom_css,
        ]);

        $themeService->activate($copy);
        AuditLogService::log('theme.created', 'theme', "Created custom theme '{$copy->name}'", $copy);

        return back()->with('success', "Custom theme '{$copy->name}' created and activated.");
    }
}
