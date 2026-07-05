<?php

namespace App\Http\Controllers\API\Customer;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Services\CategoryService;
use Illuminate\Http\Request;
use Throwable;

class CategoryController extends Controller
{
    public $categoryService;
    public function __construct(CategoryService $categoryService)
    {
        $this->categoryService = $categoryService;
    }

    public function getAllCategories(){
        try{
            $categories = $this->categoryService->getAllCategory();
            return ApiResponse::success($categories,'Categories fetch successfully!');
        }
        catch(Throwable $th){
            return ApiResponse::error('Connection issue!');
        }
    }
}
