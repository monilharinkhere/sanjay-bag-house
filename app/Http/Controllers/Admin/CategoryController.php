<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Collection;
use App\Models\Product;
use App\Services\AuditLogService;
use App\Services\MediaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        $categories = Category::with('parent')->withCount('products')->orderBy('sort_order')->orderBy('name')->get();
        $collections = Collection::withCount('products')->orderBy('sort_order')->orderBy('name')->get();
        $brands = Brand::withCount('products')->orderBy('sort_order')->orderBy('name')->get();
        $products = Product::orderBy('name')->get(['id', 'name', 'sku']);

        return view('admin.categories.index', compact('categories', 'collections', 'brands', 'products'));
    }

    public function storeCategory(Request $request, MediaService $mediaService): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'slug' => ['nullable', 'string', 'max:140'],
            'parent_id' => ['nullable', 'integer', 'exists:categories,id'],
            'description' => ['nullable', 'string'],
            'layout_style' => ['required', 'in:editorial,grid,sidebar,bento'],
            'sort_order' => ['nullable', 'integer'],
            'is_featured' => ['nullable', 'boolean'],
            'is_visible' => ['nullable', 'boolean'],
            'image_path' => ['nullable', 'string', 'max:255'],
            'banner_path' => ['nullable', 'string', 'max:255'],
            'meta_title' => ['nullable', 'string', 'max:180'],
            'meta_description' => ['nullable', 'string', 'max:320'],
        ]);

        $slug = Str::slug(($data['slug'] ?? null) ?: $data['name']);
        if (Category::where('slug', $slug)->exists()) {
            $slug .= '-'.Str::lower(Str::random(4));
        }

        if ($request->hasFile('image_file')) {
            $data['image_path'] = $mediaService->upload($request->file('image_file'), null, $data['name'])->url();
        }
        if ($request->hasFile('banner_file')) {
            $data['banner_path'] = $mediaService->upload($request->file('banner_file'), null, $data['name'].' Banner')->url();
        }

        $category = Category::create([
            'name' => $data['name'],
            'slug' => $slug,
            'parent_id' => $data['parent_id'] ?? null,
            'description' => $data['description'] ?? null,
            'layout_style' => $data['layout_style'],
            'sort_order' => (int) ($data['sort_order'] ?? 0),
            'is_featured' => $request->boolean('is_featured'),
            'is_visible' => $request->boolean('is_visible', true),
            'image_path' => $data['image_path'] ?? null,
            'banner_path' => $data['banner_path'] ?? null,
            'meta_title' => $data['meta_title'] ?? null,
            'meta_description' => $data['meta_description'] ?? null,
        ]);

        AuditLogService::log('category.created', 'categories', "Created category {$category->name}", $category);

        return back()->with('success', "Category '{$category->name}' created.");
    }

    public function updateCategory(Request $request, Category $category, MediaService $mediaService): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'parent_id' => ['nullable', 'integer'],
            'description' => ['nullable', 'string'],
            'layout_style' => ['required', 'in:editorial,grid,sidebar,bento'],
            'sort_order' => ['nullable', 'integer'],
            'image_path' => ['nullable', 'string', 'max:255'],
            'banner_path' => ['nullable', 'string', 'max:255'],
            'meta_title' => ['nullable', 'string', 'max:180'],
            'meta_description' => ['nullable', 'string', 'max:320'],
        ]);

        if ($request->hasFile('image_file') && $request->file('image_file')->isValid()) {
            $data['image_path'] = $mediaService->upload($request->file('image_file'), null, $data['name'])->url();
        }
        if ($request->hasFile('banner_file') && $request->file('banner_file')->isValid()) {
            $data['banner_path'] = $mediaService->upload($request->file('banner_file'), null, $data['name'].' Banner')->url();
        }

        $parentId = ($data['parent_id'] ?? null) == $category->id ? null : (($data['parent_id'] ?? null) ?: null);

        $category->update([
            'name' => $data['name'],
            'parent_id' => $parentId,
            'description' => $data['description'] ?? null,
            'layout_style' => $data['layout_style'],
            'sort_order' => (int) ($data['sort_order'] ?? 0),
            'is_featured' => $request->boolean('is_featured'),
            'is_visible' => $request->boolean('is_visible'),
            'image_path' => $data['image_path'] ?? $category->image_path,
            'banner_path' => $data['banner_path'] ?? $category->banner_path,
            'meta_title' => $data['meta_title'] ?? null,
            'meta_description' => $data['meta_description'] ?? null,
        ]);

        AuditLogService::log('category.updated', 'categories', "Updated category {$category->name}", $category);

        return back()->with('success', "Category '{$category->name}' updated.");
    }

    public function destroyCategory(Category $category): RedirectResponse
    {
        Category::where('parent_id', $category->id)->update(['parent_id' => $category->parent_id]);
        $name = $category->name;
        $category->delete();
        AuditLogService::log('category.deleted', 'categories', "Deleted category {$name}");

        return back()->with('success', "Category '{$name}' deleted.");
    }

    public function storeCollection(Request $request, MediaService $mediaService): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string'],
            'type' => ['required', 'in:manual,automatic'],
            'rule_field' => ['nullable', 'string'],
            'rule_operator' => ['nullable', 'string'],
            'rule_value' => ['nullable', 'string'],
            'product_ids' => ['nullable', 'array'],
            'product_ids.*' => ['integer', 'exists:products,id'],
            'image_path' => ['nullable', 'string', 'max:255'],
            'meta_title' => ['nullable', 'string', 'max:180'],
            'meta_description' => ['nullable', 'string', 'max:320'],
        ]);

        if ($request->hasFile('image_file') && $request->file('image_file')->isValid()) {
            $data['image_path'] = $mediaService->upload($request->file('image_file'), null, $data['name'])->url();
        }

        $slug = Str::slug($data['name']);
        if (Collection::where('slug', $slug)->exists()) {
            $slug .= '-'.Str::lower(Str::random(4));
        }

        $rules = null;
        if ($data['type'] === 'automatic' && ! empty($data['rule_field'])) {
            $rules = [
                'match' => 'all',
                'conditions' => [[
                    'field' => $data['rule_field'],
                    'operator' => $data['rule_operator'] ?: '=',
                    'value' => $data['rule_value'] ?? '1',
                ]],
            ];
        }

        $collection = Collection::create([
            'name' => $data['name'],
            'slug' => $slug,
            'description' => $data['description'] ?? null,
            'type' => $data['type'],
            'rules' => $rules,
            'image_path' => $data['image_path'] ?? null,
            'is_featured' => $request->boolean('is_featured'),
            'is_visible' => $request->boolean('is_visible', true),
            'meta_title' => $data['meta_title'] ?? null,
            'meta_description' => $data['meta_description'] ?? null,
        ]);

        if ($data['type'] === 'manual' && ! empty($data['product_ids'])) {
            $collection->products()->sync($data['product_ids']);
        }

        AuditLogService::log('collection.created', 'categories', "Created collection {$collection->name}", $collection);

        return back()->with('success', "Collection '{$collection->name}' created.");
    }

    public function destroyCollection(Collection $collection): RedirectResponse
    {
        $name = $collection->name;
        $collection->delete();
        AuditLogService::log('collection.deleted', 'categories', "Deleted collection {$name}");

        return back()->with('success', "Collection '{$name}' deleted.");
    }

    public function storeBrand(Request $request, MediaService $mediaService): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string'],
            'logo_path' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer'],
        ]);

        if ($request->hasFile('logo_file') && $request->file('logo_file')->isValid()) {
            $data['logo_path'] = $mediaService->upload($request->file('logo_file'), null, $data['name'].' Logo')->url();
        }

        $slug = Str::slug($data['name']);
        if (Brand::where('slug', $slug)->exists()) {
            $slug .= '-'.Str::lower(Str::random(4));
        }

        $visible = $request->has('is_visible') ? $request->boolean('is_visible') : true;

        $brand = Brand::create([
            'name' => $data['name'],
            'slug' => $slug,
            'description' => $data['description'] ?? null,
            'logo_path' => $data['logo_path'] ?? null,
            'sort_order' => (int) ($data['sort_order'] ?? 0),
            'is_featured' => $request->boolean('is_featured'),
            'is_active' => $visible,
            'is_visible' => $visible,
        ]);

        AuditLogService::log('brand.created', 'categories', "Created brand {$brand->name}", $brand);

        return back()->with('success', "Brand '{$data['name']}' added.");
    }

    public function updateBrand(Request $request, Brand $brand, MediaService $mediaService): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string'],
            'logo_path' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer'],
        ]);

        if ($request->hasFile('logo_file') && $request->file('logo_file')->isValid()) {
            $data['logo_path'] = $mediaService->upload($request->file('logo_file'), null, $data['name'].' Logo')->url();
        }

        $visible = $request->has('is_visible')
            ? $request->boolean('is_visible')
            : ($request->has('is_active') ? $request->boolean('is_active') : (bool) $brand->is_visible);

        $brand->update([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'logo_path' => $data['logo_path'] ?? $brand->logo_path,
            'sort_order' => (int) ($data['sort_order'] ?? $brand->sort_order ?? 0),
            'is_featured' => $request->has('is_featured') ? $request->boolean('is_featured') : $brand->is_featured,
            'is_active' => $visible,
            'is_visible' => $visible,
        ]);

        AuditLogService::log('brand.updated', 'categories', "Updated brand {$brand->name}", $brand);

        return back()->with('success', "Brand '{$brand->name}' updated.");
    }

    public function updateCollection(Request $request, Collection $collection): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer'],
            'image_path' => ['nullable', 'string', 'max:255'],
            'product_ids' => ['nullable', 'array'],
            'product_ids.*' => ['integer', 'exists:products,id'],
            'meta_title' => ['nullable', 'string', 'max:180'],
            'meta_description' => ['nullable', 'string', 'max:320'],
        ]);

        $collection->update([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'sort_order' => (int) ($data['sort_order'] ?? $collection->sort_order ?? 0),
            'image_path' => $data['image_path'] ?? $collection->image_path,
            'is_featured' => $request->has('is_featured') ? $request->boolean('is_featured') : $collection->is_featured,
            'is_visible' => $request->has('is_visible') ? $request->boolean('is_visible') : $collection->is_visible,
            'meta_title' => $data['meta_title'] ?? $collection->meta_title,
            'meta_description' => $data['meta_description'] ?? $collection->meta_description,
        ]);

        if ($collection->type === 'manual' && $request->has('product_ids')) {
            $collection->products()->sync((array) ($data['product_ids'] ?? []));
        }

        AuditLogService::log('collection.updated', 'categories', "Updated collection {$collection->name}", $collection);

        return back()->with('success', "Collection '{$collection->name}' updated.");
    }

    public function destroyBrand(Brand $brand): RedirectResponse
    {
        $name = $brand->name;
        $brand->delete();
        AuditLogService::log('brand.deleted', 'categories', "Deleted brand {$name}");

        return back()->with('success', 'Brand deleted.');
    }
}
