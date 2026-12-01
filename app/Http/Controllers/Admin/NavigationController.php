<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\CmsPage;
use App\Models\Collection;
use App\Models\NavigationItem;
use App\Models\NavigationMenu;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NavigationController extends Controller
{
    public function index(Request $request): View
    {
        $menus = NavigationMenu::with(['items' => fn ($q) => $q->whereNull('parent_id')->with('allChildren')])
            ->orderBy('id')
            ->get();

        $activeMenu = $request->filled('menu')
            ? $menus->firstWhere('id', $request->integer('menu'))
            : $menus->first();

        $categories = Category::where('is_visible', true)->orderBy('name')->get(['id', 'name', 'slug']);
        $collections = Collection::where('is_visible', true)->orderBy('name')->get(['id', 'name', 'slug']);
        $pages = CmsPage::published()->orderBy('title')->get(['id', 'title', 'slug']);

        return view('admin.navigation.index', compact('menus', 'activeMenu', 'categories', 'collections', 'pages'));
    }

    public function storeItem(Request $request, NavigationMenu $menu): RedirectResponse
    {
        $data = $request->validate([
            'label' => ['required', 'string', 'max:120'],
            'url' => ['required', 'string', 'max:255'],
            'parent_id' => ['nullable', 'exists:navigation_items,id'],
            'badge_text' => ['nullable', 'string', 'max:30'],
            'sort_order' => ['nullable', 'integer'],
        ]);

        NavigationItem::create([
            'navigation_menu_id' => $menu->id,
            'parent_id' => $data['parent_id'] ?: null,
            'label' => $data['label'],
            'url' => $data['url'],
            'badge_text' => $data['badge_text'] ?: null,
            'is_mega_menu' => $request->boolean('is_mega_menu'),
            'open_in_new_tab' => $request->boolean('open_in_new_tab'),
            'sort_order' => (int) ($data['sort_order'] ?? ($menu->items()->count() + 1)),
            'is_active' => true,
        ]);

        return redirect()->route('admin.navigation.index', ['menu' => $menu->id])->with('success', 'Navigation link added.');
    }

    public function destroyItem(NavigationItem $item): RedirectResponse
    {
        $menuId = $item->navigation_menu_id;
        $item->delete();

        return redirect()->route('admin.navigation.index', ['menu' => $menuId])->with('success', 'Navigation link removed.');
    }
}
