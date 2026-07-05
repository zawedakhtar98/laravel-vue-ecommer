<?php

namespace App\Repositories;

use App\Models\Product;
use App\Models\ProductImages;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Predis\Retry\Retry;

class ProductRepository implements ProductRepositoryInterface
{

    public function getAllProduct(): LengthAwarePaginator
    {
        return Product::select('id', 'name', 'stock', 'price', 'category_id')->paginate(50);
    }

    public function findById(int $id): Product
    {
        return Product::select('id', 'name', 'stock', 'price', 'category_id')->findOrFail($id);
    }

    public function getAllProductWithCategory(): LengthAwarePaginator
    {
        return Product::with('category', 'productImages')->orderBy('id','desc')->paginate(50);
    }

    public function create(array $data): Product
    {
        return Product::create($data);
    }

    public function update(array $data, int $id): Product
    {
        throw new \Exception('Not implemented');
    }

    public function delete(int $id): bool
    {
        return false;
    }

    public function InsertProductImages(array $data)
    {
        ProductImages::insert($data);
    }

    public function search(array $filters): LengthAwarePaginator
    {
        $query = Product::with('category', 'productImages');
        
        $query->when($filters['product_name'] ?? null, function ($q, $productName) {
            $q->where('name', 'like', '%' . $productName . '%');
        });

        $query->when($filters['category_name'] ?? null, function ($q, $categoryName) {
            $q->whereHas('category', function ($cq) use ($categoryName) {
                $cq->where('name', 'like', '%' . $categoryName . '%');
            });
        });
        
        $query->when($filters['min_price'] ?? null, function ($q, $minPrice) {
            $q->where('price', '>=', $minPrice);
        });
        
        $query->when($filters['max_price'] ?? null, function ($q, $maxPrice) {
            $q->where('price', '<=', $maxPrice);
        });

        $query->when($filters['out_stock'] ?? null, function ($q, $outStock) {
            $q->where('stock', '<=', $outStock);
        });
        
        $query->when($filters['category_id'] ?? null, function ($q, $category_id) {
            $q->whereIn('category_id', $category_id);
        });

        return $query->paginate(50);
    }
}
