<?php

namespace App\Services;

use App\Http\Resources\ProdcutWithImageResource;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use App\Repositories\ProductRepositoryInterface;

class ProductService{

    public $productRepository;

    public function __construct(ProductRepositoryInterface $productRepository)
    {
        $this->productRepository = $productRepository;
    }

    public function createProduct(array $productdata){

        $product = $this->productRepository->create($productdata);

        return ProductResource::make($product);
    }

    public function getAllProduct(){
        $product = $this->productRepository->getAllProduct();
        return ProductResource::collection($product);
    }
    
    public function getSingleProduct(int $id)
    {
        $product = $this->productRepository->findById($id);
        return new ProductResource($product);//single product will return like this
        // return ProductResource::make($product);//or second way we can use like this
    }

    public function getAllProductwithCategory(){    
        $product = $this->productRepository->getAllProductWithCategory();
        return ProdcutWithImageResource::collection($product);
    }

    public function addProductImages(array $data){
        $this->productRepository->InsertProductImages($data);
    }

    public function search(array $filters)
    {
        $products = $this->productRepository->search($filters);
        return ProdcutWithImageResource::collection($products);
    }

}


?>