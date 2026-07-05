<?php

namespace App\Services;

use App\Exceptions\InsufficientStockException;
use App\Exceptions\OutOfStockException;
use App\Http\Resources\CartItemResource;
use App\Http\Resources\CartResource;
use App\Repositories\CartItemRepositoryInterface;
use App\Repositories\CartRepositoryInterface;
use App\Repositories\ProductRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CartService
{
    public CartRepositoryInterface $cartRepository;

    public CartItemRepositoryInterface $cartItemRepository;

    public ProductRepositoryInterface $productRepository;

    public function __construct(
        CartRepositoryInterface $cartRepository,
        CartItemRepositoryInterface $cartItemRepository,
        ProductRepositoryInterface $productRepository
    ) {
        $this->cartRepository = $cartRepository;
        $this->cartItemRepository = $cartItemRepository;
        $this->productRepository = $productRepository;
    }

    /**
     * @param
     * inside data we have to pass [user_id,product_id,quantity,price]
     */
    public function addToCart(array $data)
    {
        $cart = $this->cartRepository->getCart((int) $data['user_id']);
        if (! $cart) {
            $cart = $this->cartRepository->add(['user_id' => $data['user_id']]);
        }
        $cartItem = $this->cartItemRepository->getItem($cart->id, $data['product_id']);

        if ($cartItem) {
            $cartItem->quantity += $data['quantity'] ?? 1;
            $cartItem->save();
        } else {
            $product = $this->productRepository->findById($data['product_id']);

            if ($data['quantity'] > $product->stock) {
                throw new OutOfStockException('Out of Stock');
            }

            $this->cartItemRepository->add([
                'cart_id' => $cart->id,
                'product_id' => $data['product_id'],
                'quantity' => $data['quantity'],
                'price' => $product->price,
            ]);
        }
        $resp = CartResource::make($cart->load(['items.product', 'user']));

        return $resp;
    }

    public function updateCartItem(int $cartItemId, int $user_id, int $quantity)
    {
        $cartItem = $this->cartItemRepository->findById($cartItemId);
        Log::info($cartItem);

        if ($quantity > $cartItem->product->stock) {
            throw new InsufficientStockException("Only {$cartItem->product->stock} units of {$cartItem->product->name} are available.");
        }

        $cartItem = $this->cartItemRepository->update($cartItemId, $user_id, $quantity);
        // $cart = $this->cartRepository->getCart($user_id);

        return CartItemResource::make($cartItem);
    }

    public function removeCartItem(int $user_id, int $cartItemId)
    {

        $this->cartItemRepository->remove($cartItemId, $user_id);
        $cart = $this->cartRepository->getCart($user_id);

        return CartResource::make($cart);
    }

    // public function getCart(int $user_id)
    // {
    //     $cart = $this->cartRepository->getCart($user_id);

    //     if (! $cart) {
    //         $cart = $this->cartRepository->add(['user_id' => $user_id]);
    //     }

    //     return CartResource::make($cart->load(['items.product', 'user']));
    // }

    public function getCart(int $user_id)
    {
        $cart = $this->cartRepository->getCart($user_id);

        if (! $cart) {
            // Instantiate an in-memory Cart instance without persisting it to the database
            $cart = new \App\Models\Cart([
                'user_id' => $user_id,
                'status' => 'active',
            ]);
            $cart->setRelation('user', \App\Models\User::find($user_id));
            $cart->setRelation('items', new \Illuminate\Database\Eloquent\Collection());
        } else {
            $cart->load(['items.product', 'user']);
        }

        return CartResource::make($cart);
    }
}
