<?php

namespace App\Repositories;

use App\Models\Cart;
use App\Models\CartItem;

class CartItemRepository implements CartItemRepositoryInterface
{
    public function getItem(int $cartId, int $product_id): ?CartItem
    {
        return CartItem::where(['cart_id' => $cartId, 'product_id' => $product_id])->first();
    }

    public function findById(int $cartItemId): ?CartItem
    {
        return CartItem::find($cartItemId);
    }

    public function add(array $data): CartItem
    {
        return CartItem::create($data);
    }

    public function update(int $cartItemId, int $user_id, int $quantity): ?CartItem
    {
        $cartItem = CartItem::with('cart')->whereHas('cart', function ($query) use ($user_id) {
            $query->where('user_id', $user_id);
        })->findOrFail($cartItemId);

        if ($quantity > 0) {
            $cartItem->quantity = $quantity;
        }
        $cartItem->save();

        return $cartItem;
    }

    public function remove(int $id, int $user_id): bool
    {
        $cartItem = CartItem::where('id', $id)
            ->whereHas('cart', fn ($q) => $q->where('user_id', $user_id))->firstOrFail();

        $cartId = $cartItem->cart_id;

        $cartItem->delete();

        $cart = Cart::withCount('items')->findOrFail($cartId);

        if ($cart->items_count === 0) {
            $cart->status = 'abandoned';
            $cart->save();
        }

        return true;
    }
}
