<?php

namespace App\Repositories;

use App\Models\CartItem;

interface CartItemRepositoryInterface
{
    public function findById(int $cartItemId): ?CartItem;

    public function getItem(int $cartId, int $product_id): ?CartItem;

    public function add(array $data): CartItem;

    public function update(int $ItemId, int $user_id, int $quantity): ?CartItem;

    public function remove(int $ItemId, int $user_id): ?bool;
}
