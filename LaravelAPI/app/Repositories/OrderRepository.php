<?php

namespace App\Repositories;

use App\Models\Order;

class OrderRepository implements OrderRepositoryInterface
{
    public function create(array $data)
    {
        return Order::create($data);
    }

    public function findById(int $id)
    {
        return Order::find($id);
    }

    public function getByUserId(int $userId)
    {
        return Order::where('user_id', $userId)->get();
    }

    public function markConfirm(int $orderId){
        $order = Order::findOrFail($orderId);
        $order->update(['status'=>'confirmed']);
        return $order;
    }
}
