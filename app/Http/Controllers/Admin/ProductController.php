<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Collection;
use App\Models\Product;
use App\Models\ProductAttribute;
use App\Models\ProductImage;
use App\Models\ProductRelation;
use App\Models\ProductReview;
use App\Models\ProductVariant;
use App\Services\AuditLogService;
use App\Services\InventoryService;
use App\Services\MediaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $query = Product::with(['primaryCategory', 'brand', 'variants'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }
        if ($request->filled('category_id')) {
            $query->where('primary_category_id', $request->integer('category_id'));
        }
        if ($request->filled('q')) {
            $q = '%'.$request->string('q').'%';
            $query->where(fn ($s) => $s->where('name', 'like', $q)->orWhere('sku', 'like', $q));
        }

        $products = $query->paginate(20)->withQueryString();
        $categories = Category::orderBy('name')->get();
        $pendingReviews = ProductReview::with('product')->where('status', 'pending')->latest()->limit(10)->get();

        return view('admin.products.index', compact('products', 'categories', 'pendingReviews'));
    }

    public function create(): View
    {
        return view('admin.products.form', [
            'product' => new Product([
                'product_type' => 'simple',
                'status' => 'published',
                'visibility' => 'visible',
                'manage_stock' => true,
                'stock_quantity' => 15,
                'low_stock_threshold' => 5,
                'tax_class' => 'standard',
                'weight_grams' => 850,
            ]),
            'categories' => Category::orderBy('name')->get(),
            'collections' => Collection::orderBy('name')->get(),
            'brands' => Brand::orderBy('name')->get(),
            'attributes' => ProductAttribute::all(),
            'allProducts' => Product::orderBy('name')->get(['id', 'name', 'sku']),
        ]);
    }

    public function store(Request $request, MediaService $mediaService, InventoryService $inventory): RedirectResponse
    {
        $data = $this->validatedData($request);

        return DB::transaction(function () use ($request, $data, $mediaService, $inventory) {
            $slug = Str::slug(($data['slug'] ?? null) ?: $data['name']);
            if (Product::where('slug', $slug)->exists()) {
                $slug .= '-'.Str::lower(Str::random(4));
            }

            $product = Product::create(array_merge($data, [
                'slug' => $slug,
                'stock_status' => ((int) $data['stock_quantity'] > 0 || $request->boolean('allow_backorders')) ? 'in_stock' : 'out_of_stock',
            ]));

            $this->syncRelationsAndMedia($request, $product, $mediaService);

            if ($product->product_type === 'simple' && $product->manage_stock && $product->stock_quantity > 0) {
                $inventory->adjustStock($product, (int) $product->stock_quantity, 'set', 'initial', null, 'Initial product creation');
            }

            AuditLogService::log('product.created', 'products', "Created product {$product->name} ({$product->sku})", $product);

            return redirect()->route('admin.products.index')->with('success', "Product '{$product->name}' created.");
        });
    }

    public function edit(Product $product): View
    {
        $product->load(['images', 'variants', 'categories', 'collections', 'relatedProducts', 'upsellProducts', 'crossSellProducts']);

        return view('admin.products.form', [
            'product' => $product,
            'categories' => Category::orderBy('name')->get(),
            'collections' => Collection::orderBy('name')->get(),
            'brands' => Brand::orderBy('name')->get(),
            'attributes' => ProductAttribute::all(),
            'allProducts' => Product::where('id', '!=', $product->id)->orderBy('name')->get(['id', 'name', 'sku']),
        ]);
    }

    public function update(Request $request, Product $product, MediaService $mediaService): RedirectResponse
    {
        $data = $this->validatedData($request, $product->id);

        return DB::transaction(function () use ($request, $product, $data, $mediaService) {
            if (! empty($data['slug']) && $data['slug'] !== $product->slug) {
                $slug = Str::slug($data['slug']);
                if (Product::where('slug', $slug)->where('id', '!=', $product->id)->exists()) {
                    $slug .= '-'.Str::lower(Str::random(4));
                }
                $data['slug'] = $slug;
            } else {
                unset($data['slug']);
            }

            $data['stock_status'] = ((int) $data['stock_quantity'] > 0 || $request->boolean('allow_backorders')) ? 'in_stock' : 'out_of_stock';
            $product->update($data);

            $this->syncRelationsAndMedia($request, $product, $mediaService);

            AuditLogService::log('product.updated', 'products', "Updated product {$product->name} ({$product->sku})", $product);

            return redirect()->route('admin.products.edit', $product)->with('success', "Product '{$product->name}' updated.");
        });
    }

    public function duplicate(Product $product): RedirectResponse
    {
        $product->load(['images', 'variants', 'categories', 'collections']);

        $copy = $product->replicate(['sales_count', 'views_count', 'rating_avg', 'rating_count']);
        $copy->name = $product->name.' (Copy)';
        $copy->slug = $product->slug.'-copy-'.Str::lower(Str::random(4));
        $copy->sku = $product->sku.'-COPY-'.strtoupper(Str::random(3));
        $copy->status = 'draft';
        $copy->save();

        $copy->categories()->sync($product->categories->pluck('id')->all());
        $copy->collections()->sync($product->collections->pluck('id')->all());

        foreach ($product->images as $img) {
            ProductImage::create([
                'product_id' => $copy->id,
                'media_file_id' => $img->media_file_id,
                'path' => $img->path,
                'webp_path' => $img->webp_path,
                'alt_text' => $img->alt_text,
                'sort_order' => $img->sort_order,
                'is_primary' => $img->is_primary,
            ]);
        }

        foreach ($product->variants as $v) {
            $vCopy = $v->replicate();
            $vCopy->product_id = $copy->id;
            $vCopy->sku = $v->sku.'-'.strtoupper(Str::random(3));
            $vCopy->save();
        }

        AuditLogService::log('product.duplicated', 'products', "Duplicated {$product->sku} -> {$copy->sku}", $copy);

        return redirect()->route('admin.products.edit', $copy)->with('success', "Duplicated product as draft '{$copy->name}'.");
    }

    public function bulkAction(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'action' => ['required', 'in:publish,draft,feature,unfeature,delete'],
            'product_ids' => ['required', 'array', 'min:1'],
            'product_ids.*' => ['integer', 'exists:products,id'],
        ]);

        $query = Product::whereIn('id', $data['product_ids']);
        $count = count($data['product_ids']);

        match ($data['action']) {
            'publish' => $query->update(['status' => 'published']),
            'draft' => $query->update(['status' => 'draft']),
            'feature' => $query->update(['is_featured' => true]),
            'unfeature' => $query->update(['is_featured' => false]),
            'delete' => $query->delete(),
        };

        AuditLogService::log('product.bulk_'.$data['action'], 'products', "Executed bulk {$data['action']} on {$count} products");

        return back()->with('success', "Applied '{$data['action']}' to {$count} product(s).");
    }

    public function destroy(Product $product): RedirectResponse
    {
        $name = $product->name;
        AuditLogService::log('product.deleted', 'products', "Deleted product {$name} ({$product->sku})");
        $product->delete();

        return redirect()->route('admin.products.index')->with('success', "Product '{$name}' deleted.");
    }

    public function exportCsv(): StreamedResponse
    {
        $products = Product::with('primaryCategory')->orderBy('id')->get();

        return response()->streamDownload(function () use ($products) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['sku', 'name', 'slug', 'product_type', 'status', 'category', 'regular_price', 'sale_price', 'cost_price', 'stock_quantity', 'low_stock_threshold', 'hsn_code', 'short_description']);
            foreach ($products as $p) {
                fputcsv($out, [
                    $p->sku,
                    $p->name,
                    $p->slug,
                    $p->product_type,
                    $p->status,
                    $p->primaryCategory?->slug,
                    $p->regular_price,
                    $p->sale_price,
                    $p->cost_price,
                    $p->stock_quantity,
                    $p->low_stock_threshold,
                    $p->hsn_code,
                    $p->short_description,
                ]);
            }
            fclose($out);
        }, 'products-catalog-'.now()->format('Ymd').'.csv', ['Content-Type' => 'text/csv']);
    }

    public function importCsv(Request $request): RedirectResponse
    {
        $request->validate([
            'csv_file' => ['required', 'file', 'mimes:csv,txt', 'max:5120'],
        ]);

        $handle = fopen($request->file('csv_file')->getRealPath(), 'r');
        $header = fgetcsv($handle);
        if (! $header) {
            return back()->with('error', 'Empty CSV file.');
        }

        $columns = array_map(fn ($h) => strtolower(trim((string) $h)), $header);
        $imported = 0;

        while (($row = fgetcsv($handle)) !== false) {
            if (count($row) < 2) {
                continue;
            }
            $assoc = [];
            foreach ($columns as $idx => $col) {
                $assoc[$col] = $row[$idx] ?? null;
            }
            if (empty($assoc['sku']) || empty($assoc['name'])) {
                continue;
            }

            $catId = ! empty($assoc['category']) ? Category::where('slug', trim($assoc['category']))->value('id') : null;
            $stock = isset($assoc['stock_quantity']) ? (int) $assoc['stock_quantity'] : 10;

            Product::updateOrCreate(
                ['sku' => trim($assoc['sku'])],
                [
                    'name' => trim($assoc['name']),
                    'slug' => Str::slug($assoc['slug'] ?? $assoc['name']).'-'.Str::lower(Str::random(3)),
                    'product_type' => in_array($assoc['product_type'] ?? '', ['simple', 'variable'], true) ? $assoc['product_type'] : 'simple',
                    'status' => in_array($assoc['status'] ?? '', ['published', 'draft'], true) ? $assoc['status'] : 'published',
                    'primary_category_id' => $catId,
                    'regular_price' => (float) ($assoc['regular_price'] ?? 0),
                    'sale_price' => ($assoc['sale_price'] ?? '') !== '' ? (float) $assoc['sale_price'] : null,
                    'cost_price' => ($assoc['cost_price'] ?? '') !== '' ? (float) $assoc['cost_price'] : null,
                    'stock_quantity' => $stock,
                    'low_stock_threshold' => (int) ($assoc['low_stock_threshold'] ?? 5),
                    'stock_status' => $stock > 0 ? 'in_stock' : 'out_of_stock',
                    'hsn_code' => $assoc['hsn_code'] ?? null,
                    'short_description' => $assoc['short_description'] ?? null,
                ]
            );
            $imported++;
        }
        fclose($handle);

        AuditLogService::log('product.csv_imported', 'products', "Imported/updated {$imported} products via CSV");

        return back()->with('success', "Successfully imported/updated {$imported} product(s) from CSV.");
    }

    public function moderateReview(Request $request, ProductReview $review): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:approved,rejected,pending'],
            'admin_reply' => ['nullable', 'string', 'max:1000'],
        ]);

        $review->update($data);
        $review->product?->refreshRatingStats();

        return back()->with('success', 'Review status updated.');
    }

    private function validatedData(Request $request, ?int $ignoreId = null): array
    {
        $skuRule = 'unique:products,sku'.($ignoreId ? ",{$ignoreId}" : '');

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:200'],
            'slug' => ['nullable', 'string', 'max:220'],
            'sku' => ['required', 'string', 'max:80', $skuRule],
            'barcode' => ['nullable', 'string', 'max:80'],
            'product_type' => ['required', 'in:simple,variable'],
            'status' => ['required', 'in:published,draft,scheduled,archived'],
            'visibility' => ['required', 'in:visible,catalog,search,hidden'],
            'published_at' => ['nullable', 'date'],
            'brand_id' => ['nullable', 'integer', 'exists:brands,id'],
            'primary_category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'short_description' => ['nullable', 'string', 'max:800'],
            'description' => ['nullable', 'string'],
            'regular_price' => ['required', 'numeric', 'min:0'],
            'sale_price' => ['nullable', 'numeric', 'min:0'],
            'cost_price' => ['nullable', 'numeric', 'min:0'],
            'tax_class' => ['required', 'in:standard,reduced,zero,exempt'],
            'hsn_code' => ['nullable', 'string', 'max:24'],
            'stock_quantity' => ['required', 'integer', 'min:0'],
            'low_stock_threshold' => ['required', 'integer', 'min:0'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999999'],
            'weight_grams' => ['nullable', 'integer', 'min:0'],
            'length_cm' => ['nullable', 'numeric', 'min:0'],
            'width_cm' => ['nullable', 'numeric', 'min:0'],
            'height_cm' => ['nullable', 'numeric', 'min:0'],
            'material' => ['nullable', 'string', 'max:180'],
            'dimensions' => ['nullable', 'string', 'max:180'],
            'featured_image' => ['nullable', 'string', 'max:255'],
            'video_url' => ['nullable', 'string', 'max:255'],
            'tags_csv' => ['nullable', 'string', 'max:500'],
            'meta_title' => ['nullable', 'string', 'max:180'],
            'meta_description' => ['nullable', 'string', 'max:320'],
            'canonical_url' => ['nullable', 'string', 'max:255'],
        ]);

        $tags = ! empty($validated['tags_csv'])
            ? array_values(array_filter(array_map('trim', explode(',', $validated['tags_csv']))))
            : [];
        unset($validated['tags_csv']);

        // Specifications key-value arrays
        $specKeys = (array) $request->input('spec_keys', []);
        $specVals = (array) $request->input('spec_values', []);
        $specs = [];
        foreach ($specKeys as $i => $k) {
            if (trim((string) $k) !== '' && trim((string) ($specVals[$i] ?? '')) !== '') {
                $specs[trim((string) $k)] = trim((string) $specVals[$i]);
            }
        }

        return array_merge($validated, [
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'manage_stock' => $request->boolean('manage_stock', true),
            'allow_backorders' => $request->boolean('allow_backorders', false),
            'is_featured' => $request->boolean('is_featured'),
            'is_new' => $request->boolean('is_new'),
            'is_trending' => $request->boolean('is_trending'),
            'tags' => $tags,
            'specifications' => $specs,
        ]);
    }

    private function syncRelationsAndMedia(Request $request, Product $product, MediaService $mediaService): void
    {
        // Sync categories & collections
        $catIds = array_filter((array) $request->input('category_ids', []));
        if ($product->primary_category_id && ! in_array($product->primary_category_id, $catIds)) {
            $catIds[] = $product->primary_category_id;
        }
        $product->categories()->sync($catIds);
        $product->collections()->sync(array_filter((array) $request->input('collection_ids', [])));

        // Upload direct primary featured image if provided
        if ($request->hasFile('featured_image_file') && $request->file('featured_image_file')->isValid()) {
            $primaryMedia = $mediaService->upload($request->file('featured_image_file'), null, $product->name);
            $product->update(['featured_image' => $primaryMedia->url()]);
        }

        // Upload direct product video if provided
        if ($request->hasFile('video_file') && $request->file('video_file')->isValid()) {
            $videoMedia = $mediaService->upload($request->file('video_file'), null, $product->name.' Video');
            $product->update(['video_url' => $videoMedia->url()]);
        }

        // Upload product brochure / care guide PDF if provided
        if ($request->hasFile('brochure_file') && $request->file('brochure_file')->isValid()) {
            $pdfMedia = $mediaService->upload($request->file('brochure_file'), null, $product->name.' Brochure PDF');
            $currentSpecs = is_array($product->specifications) ? $product->specifications : [];
            $currentSpecs['Product Brochure PDF'] = $pdfMedia->url();
            $product->update(['specifications' => $currentSpecs]);
        }

        // Upload new gallery files if provided
        if ($request->hasFile('gallery_files')) {
            $nextSort = (int) $product->images()->max('sort_order') + 1;
            foreach ($request->file('gallery_files') as $file) {
                if (! $file || ! $file->isValid()) {
                    continue;
                }
                $media = $mediaService->upload($file, null, $product->name);
                if ($media->file_type === 'document') {
                    $currentSpecs = is_array($product->specifications) ? $product->specifications : [];
                    $currentSpecs['Product Brochure PDF'] = $media->url();
                    $product->update(['specifications' => $currentSpecs]);

                    continue;
                }
                ProductImage::create([
                    'product_id' => $product->id,
                    'media_file_id' => $media->id,
                    'path' => $media->url(),
                    'webp_path' => $media->webpUrl(),
                    'alt_text' => $product->name,
                    'sort_order' => $nextSort++,
                ]);
                if (! $product->featured_image) {
                    $product->update(['featured_image' => $media->url()]);
                }
            }
        }

        // Sync related / upsell / cross-sell products
        ProductRelation::where('product_id', $product->id)->delete();
        foreach (['related' => 'related_ids', 'upsell' => 'upsell_ids', 'cross_sell' => 'cross_sell_ids'] as $type => $inputKey) {
            foreach (array_values(array_filter((array) $request->input($inputKey, []))) as $idx => $relId) {
                if ((int) $relId !== $product->id) {
                    ProductRelation::create([
                        'product_id' => $product->id,
                        'related_product_id' => (int) $relId,
                        'relation_type' => $type,
                        'sort_order' => $idx,
                    ]);
                }
            }
        }

        // Sync product variants when product_type === 'variable'
        if ($product->product_type === 'variable' && $request->has('variants')) {
            $submittedVariants = (array) $request->input('variants', []);
            $keepIds = [];
            $aggregateStock = 0;

            foreach ($submittedVariants as $idx => $vRow) {
                if (empty($vRow['name']) || empty($vRow['sku'])) {
                    continue;
                }
                $optJson = [];
                if (! empty($vRow['color'])) {
                    $optJson['Color'] = $vRow['color'];
                }
                if (! empty($vRow['size'])) {
                    $optJson['Size'] = $vRow['size'];
                }
                if (empty($optJson)) {
                    $optJson['Option'] = $vRow['name'];
                }

                $payload = [
                    'product_id' => $product->id,
                    'name' => $vRow['name'],
                    'sku' => $vRow['sku'],
                    'option_values' => $optJson,
                    'regular_price' => (float) ($vRow['regular_price'] ?? $product->regular_price),
                    'sale_price' => ($vRow['sale_price'] ?? '') !== '' ? (float) $vRow['sale_price'] : null,
                    'stock_quantity' => (int) ($vRow['stock_quantity'] ?? 0),
                    'is_active' => true,
                    'sort_order' => $idx,
                ];

                if (! empty($vRow['id'])) {
                    $variant = ProductVariant::where('product_id', $product->id)->whereKey($vRow['id'])->first();
                    if ($variant) {
                        $variant->update($payload);
                        $keepIds[] = $variant->id;
                        $aggregateStock += $variant->stock_quantity;

                        continue;
                    }
                }

                $created = ProductVariant::create($payload);
                $keepIds[] = $created->id;
                $aggregateStock += $created->stock_quantity;
            }

            ProductVariant::where('product_id', $product->id)->whereNotIn('id', $keepIds)->delete();
            $product->update([
                'stock_quantity' => $aggregateStock,
                'stock_status' => $aggregateStock > 0 || $product->allow_backorders ? 'in_stock' : 'out_of_stock',
            ]);
        }
    }
}
