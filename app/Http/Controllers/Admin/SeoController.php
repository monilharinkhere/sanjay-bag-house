<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SeoRedirect;
use App\Services\SettingsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class SeoController extends Controller
{
    public function index(SettingsService $settings): View
    {
        $redirects = SeoRedirect::orderByDesc('id')->get();
        $seoSettings = $settings->all();

        return view('admin.seo.index', compact('redirects', 'seoSettings'));
    }

    public function updateDefaults(Request $request, SettingsService $settings): RedirectResponse
    {
        $data = $request->validate([
            'seo_default_title' => ['nullable', 'string', 'max:190'],
            'seo_title_suffix' => ['nullable', 'string', 'max:80'],
            'seo_default_description' => ['nullable', 'string', 'max:320'],
            'robots_txt_custom' => ['nullable', 'string', 'max:2000'],
        ]);

        $settings->updateMany($data, Auth::id());

        return back()->with('success', 'SEO metadata defaults & robots.txt rules saved.');
    }

    public function storeRedirect(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'source_path' => ['required', 'string', 'max:255'],
            'target_url' => ['required', 'string', 'max:255'],
            'status_code' => ['required', 'in:301,302'],
        ]);

        $source = '/'.ltrim(trim($data['source_path']), '/');

        SeoRedirect::updateOrCreate(
            ['source_path' => $source],
            [
                'target_url' => trim($data['target_url']),
                'status_code' => (int) $data['status_code'],
                'is_active' => true,
            ]
        );

        return back()->with('success', "Redirect {$source} → {$data['target_url']} saved.");
    }

    public function destroyRedirect(SeoRedirect $redirect): RedirectResponse
    {
        $redirect->delete();

        return back()->with('success', 'Redirect rule deleted.');
    }
}
