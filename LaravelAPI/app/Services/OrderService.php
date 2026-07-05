<?php

namespace App\Services;

use App\Exceptions\InsufficientStockException;
use App\Repositories\CartItemRepositoryInterface;
use App\Repositories\CartRepositoryInterface;
use App\Repositories\OrderItemRepositoryInterface;
use App\Repositories\OrderRepositoryInterface;
use App\Repositories\ShippingAddressRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class OrderService
{
    public OrderRepositoryInterface $orderRepository;
    public OrderItemRepositoryInterface $orderItemRepository;
    public ShippingAddressRepositoryInterface $shippingAddressRepository;
    public CartRepositoryInterface $cartRepository;
    public CartItemRepositoryInterface $cartItemRepository;

    public function __construct(
        OrderRepositoryInterface $orderRepository,
        OrderItemRepositoryInterface $orderItemRepository,
        ShippingAddressRepositoryInterface $shippingAddressRepository,
        CartRepositoryInterface $cartRepository,
        CartItemRepositoryInterface $cartItemRepository
    ) {
        $this->orderRepository = $orderRepository;
        $this->orderItemRepository = $orderItemRepository;
        $this->shippingAddressRepository = $shippingAddressRepository;
        $this->cartRepository = $cartRepository;
        $this->cartItemRepository = $cartItemRepository;
    }

    public function checkout(int $userId)
    {
        $cart = $this->cartRepository->getCart($userId);
        
        if (!$cart || $cart->items->isEmpty()) {
            throw new \Exception('Cart is empty');
        }
        return DB::transaction(function () use ($cart) {
            $totalAmount = 0;
            foreach ($cart->items as $item) {
                if ($item->quantity > $item->product->stock) {
                    throw new InsufficientStockException("Only {$item->product->stock} units of {$item->product->name} are available.");
                }
                $totalAmount += $item->quantity * $item->product->price;
            }
            return true;
        });
    }
}