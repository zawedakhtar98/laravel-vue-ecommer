<?php

namespace App\Http\Controllers\API\Admin;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\ProuctRequest;
use App\Services\ProductService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class ProductController extends Controller
{
    public $productService;

    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
    }

    public function createProduct(ProuctRequest $request)
    {
        // Log::info('createProduct func ProductController');
        try {
            DB::beginTransaction();
            $productData = $request->validated();
            if ($request->hasFile('thum_img')) {
                $path = $request->file('thum_img')->store('products/thumnail', 'public');
                $productData['thum_img'] = basename($path);
            }
            //inserting product into product table
            $response = $this->productService->createProduct($productData);

            if ($request->hasFile('product_images')) {
                $prodImg = [];
                foreach ($request->file('product_images') as $img) {
                    $img_path = $img->store('products/images', 'public');
                    $prodImg[] = ['images' => $img_path, 'product_id' => $response->id];
                }
                Log::info(json_encode($prodImg));
                $this->productService->addProductImages($prodImg);
            }
            DB::commit();
            return ApiResponse::success($response, 'Product created successfully!');
        } catch (Throwable $th) {
            DB::rollBack();
            return ApiResponse::error($th->getMessage());
        }
    }

    public function getAllProduct()
    {
        try {
            $response = $this->productService->getAllProduct();
            return ApiResponse::success($response);
        } catch (\Throwable $th) {
            return ApiResponse::error();
        }
    }

    public function getSingleProduct(int $id)
    {
        try {
            $response = $this->productService->getSingleProduct($id);
            return ApiResponse::success($response);
        } catch (\Throwable $th) {
            return ApiResponse::error($th->getMessage());
        }
    }

    public function getAllProductwithCategory()
    {
        try {
            $response = $this->productService->getAllProductwithCategory();
            Log::info([
                'current_page' => $response->currentPage(),
                'last_page' => $response->lastPage(),
                'total' => $response->total(),
            ]);
            return ApiResponse::success($response);
        } catch (\Throwable $th) {
            return ApiResponse::error();
        }
    }

    public function search(Request $request)
    {
            try {
                $filters = $request->only(['product_name', 'category_name', 'min_price', 'out_stock']);

                $products = $this->productService->search($filters);
                // ksort($filters);
                // $cacheKey = 'product_search_' . md5(json_encode($filters));
                // $products = Cache::remember($cacheKey, Carbon::now()->addMinutes(5), function () use ($filters) {
                //     return $this->productService->search($filters);
                // });
                return ApiResponse::success($products);
            } catch (\Throwable $th) {
                return ApiResponse::error($th->getMessage());
            }
    }
}
