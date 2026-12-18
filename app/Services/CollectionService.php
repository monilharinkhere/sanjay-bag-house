<?php

namespace App\Services;

use App\Models\Collection;
use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;

class CollectionService
{
    /**
     * Resolve Eloquent query of storefront-visible products belonging to a manual or rule-based collection.
     * All `products.*` columns are explicitly table-qualified so manual collections (`collection_product` join)
     * never raise SQLSTATE[23000]: 1052 ambiguous column errors on MySQL.
     */
    public function queryForCollection(Collection $collection): Builder
    {
        if ($collection->type === 'manual' || empty($collection->rules['conditions'])) {
            return $collection->products()->getQuery()->publishedForStorefront();
        }

        $match = ($collection->rules['match'] ?? 'all') === 'any' ? 'any' : 'all';
        $conditions = $collection->rules['conditions'] ?? [];

        $query = Product::query()->publishedForStorefront();

        $query->where(function (Builder $group) use ($conditions, $match) {
            foreach ($conditions as $cond) {
                $field = $cond['field'] ?? '';
                $op = $cond['operator'] ?? '=';
                $val = $cond['value'] ?? null;

                $method = $match === 'any' ? 'orWhere' : 'where';

                switch ($field) {
                    case 'is_featured':
                    case 'is_new':
                    case 'is_trending':
                        $group->{$method}("products.{$field}", filter_var($val, FILTER_VALIDATE_BOOLEAN));
                        break;

                    case 'on_sale':
                        $group->{$method}(function (Builder $sq) {
                            $sq->whereNotNull('products.sale_price')
                                ->whereColumn('products.sale_price', '<', 'products.regular_price');
                        });
                        break;

                    case 'price':
                        if (in_array($op, ['>', '>=', '<', '<=', '='], true) && is_numeric($val)) {
                            $group->{$method}('products.regular_price', $op, (float) $val);
                        }
                        break;

                    case 'stock_quantity':
                        if (in_array($op, ['>', '>=', '<', '<=', '='], true) && is_numeric($val)) {
                            $group->{$method}('products.stock_quantity', $op, (int) $val);
                        }
                        break;

                    case 'category_id':
                        if (is_numeric($val)) {
                            $group->{$method}('products.primary_category_id', (int) $val);
                        }
                        break;

                    case 'brand_id':
                        if (is_numeric($val)) {
                            $group->{$method}('products.brand_id', (int) $val);
                        }
                        break;

                    case 'tag':
                        if (! empty($val)) {
                            $group->{$method.'JsonContains'}('products.tags', (string) $val);
                        }
                        break;
                }
            }
        });

        return $query;
    }
}
