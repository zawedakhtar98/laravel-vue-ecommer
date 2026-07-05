<?php

namespace App\Http\Controllers\API\Customer;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\CartRequest;
use App\Services\CartService;
use Illuminate\Http\Request;
use Throwable;

class CartController extends Controller
{
    public $cartService;

    public function __construct(CartService $cartService)
    {
        $this->cartService = $cartService;
    }

    public function addToCart(CartRequest $request)
    {
        $cartData = $request->validated();
        try {
            $cartData['user_id'] = auth('api')->user()->id;
            $cartData['quantity'] = $request->quantity ?? 1;
            $cartData['product_id'] = $request->product_id;
            $cart = $this->cartService->addToCart($cartData);

            return ApiResponse::success($cart);
        } catch (Throwable $th) {
            return ApiResponse::error($th->getMessage());
        }
    }

    public function updateCart(Request $request, int $ItemId)
    {

        $request->validate([
            'quantity' => 'required|min:1',
        ]);

        try {
            $userId = auth('api')->user()->id;
            $cart = $this->cartService->updateCartItem($ItemId, $userId, $request->quantity);

            return ApiResponse::success($cart, 'Item updated successfully!');
        } catch (Throwable $th) {
            return ApiResponse::error($th->getMessage());
        }
    }

    public function removeCart(Request $request, int $id)
    {
        try {

            $userId = auth('api')->user()->id;
            $cart = $this->cartService->removeCartItem($userId, $id);

            return ApiResponse::success([], 'Item remove successfully!');

        } catch (Throwable $th) {
            return ApiResponse::error($th->getMessage());
        }
    }

    public function getCart()
    {
        try {

            $cart = $this->cartService->getCart(auth('api')->user()->id);

            return ApiResponse::success($cart);
        } catch (Throwable $th) {
            return ApiResponse::error($th->getMessage());
        }
    }

    public function checkout(\App\Services\OrderService $orderService)
    {

        try {
            $userId = auth('api')->user()->id;
            $order = $orderService->checkout($userId);

            return ApiResponse::success([], 'Checkout successful!');
        } catch (Throwable $th) {
            return ApiResponse::error($th->getMessage());
        }
    }

    
}
