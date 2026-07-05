<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Repositories\CartItemRepositoryInterface;
use App\Repositories\CartRepository;
use App\Repositories\CartItemRepository;
use App\Repositories\CartRepositoryInterface;
use App\Repositories\ProductRepository;
use App\Repositories\ProductRepositoryInterface;
use App\Repositories\CategoryRepositoryInterface;
use App\Repositories\CategoryRepository;;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(
            ProductRepositoryInterface::class,
            ProductRepository::class
        );
        $this->app->bind(CategoryRepositoryInterface::class, CategoryRepository::class);
        $this->app->bind(CartRepositoryInterface::class, CartRepository::class);
        $this->app->bind(CartItemRepositoryInterface::class, CartItemRepository::class);
        $this->app->bind(\App\Repositories\ShippingAddressRepositoryInterface::class, \App\Repositories\ShippingAddressRepository::class);
        $this->app->bind(\App\Repositories\OrderRepositoryInterface::class, \App\Repositories\OrderRepository::class);
        $this->app->bind(\App\Repositories\OrderItemRepositoryInterface::class, \App\Repositories\OrderItemRepository::class);
        $this->app->bind(\App\Repositories\PaymentRepositoryInterface::class, \App\Repositories\PaymentRepository::class);
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
