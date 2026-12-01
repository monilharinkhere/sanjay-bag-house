<?php

namespace App\Services;

use App\Models\Collection;
use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;

class CollectionService
{
    public function queryForCollection(Collection $collection): Builder
    {
        if ($collection->type === 'manual') {
            return $collection->products()->getQuery()->publishedForStorefront();
        }

        $query = Product::query()->publishedForStorefront();
        $rules = $collection->rules ?? [];
        $match = ($rules['match'] ?? 'all') === 'any' ? 'or' : 'and';
        $conditions = $rules['conditions'] ?? [];

        if (empty($conditions)) {
            return $query->where('is_featured', true);
        }

        $query->where(function (Builder $group) use ($conditions, $match) {
            foreach ($conditions as $cond) {
                $field = $cond['field'] ?? '';
                $op = $cond['operator'] ?? '=';
                $val = $cond['value'] ?? null;
                $method = $match === 'or' ? 'orWhere' : 'where';

                match ($field) {
                    'price' => $group->{$method}('regular_price', in_array($op, ['>=', '<=', '>', '<', '='], true) ? $op : '>=', (float) $val),
                    'on_sale' => $group->{$method}(function (Builder $sq) {
                        $sq->whereNotNull('sale_price')->whereColumn('sale_price', '<', 'regular_price');
                    }),
                    'is_featured' => $group->{$method}('is_featured', filter_var($val, FILTER_VALIDATE_BOOLEAN)),
                    'is_new' => $group->{$method}('is_new', filter_var($val, FILTER_VALIDATE_BOOLEAN)),
                    'is_trending' => $group->{$method}('is_trending', filter_var($val, FILTER_VALIDATE_BOOLEAN)),
                    'category_id' => $group->{$method}('primary_category_id', (int) $val),
                    'in_stock' => $group->{$method}('stock_quantity', '>', 0),
                    'tag' => $group->{$method}('tags', 'like', '%"'.$val.'"%'),
                    default => null,
                };
            }
        });

        return $query;
    }
}
