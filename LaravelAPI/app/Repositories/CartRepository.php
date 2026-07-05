<?php

namespace App\Repositories;

use App\Models\Cart;
use App\Models\CartItem;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;

class CartRepository implements CartRepositoryInterface
{

    public function add(array $data): Cart
    {
        return Cart::create($data);
    }

    public function update(int $id, array $data): Cart
    {
        $cart = Cart::findOrFail($id);
        $cart->update($data);
        return $cart->fresh();
    }

    public function remove(int $id): bool
    {
        $cart = Cart::findOrFail($id);
        return $cart->delete();
    }

    public function getCart(int $user_id): Cart|null
    {
        return Cart::where('user_id', $user_id)->where('status' ,'active')->first();
    }

    public function getCartWithItem(int $user_id): ?Cart
    {
        return  Cart::with('items')
            ->where('user_id', $user_id)
            ->where('status', 'active')
            ->first();
    }

    public function clearCart(int $userId)
    {
        $cart = Cart::where(['user_id'=>$userId, 'status' => 'active'])->first();
        if (!$cart) {
            return;
        }
        
        // Delete all cart items
        CartItem::where('cart_id', $cart->id)->delete();
        
        // Only update status to mark cart as converted
        Cart::where('id', $cart->id)->update([
            'status'     => 'converted',
            'updated_at' => Carbon::now(),
        ]);
    }
}
