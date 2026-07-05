<?php

namespace App\Repositories;

use App\Models\Cart;
use Illuminate\Database\Eloquent\Collection;

interface CartRepositoryInterface {
    /**
     * @param
     * int $user_id
     * array $data
     */
    public function add(array $data): Cart;

    public function update(int $id, array $data): Cart; 
    
    public function remove(int $id): bool|null;
    public function clearCart(int $userId);
    public function getCart(int $user_id):Cart|null;
    public function getCartWithItem(int $userId):?Cart;
    
}