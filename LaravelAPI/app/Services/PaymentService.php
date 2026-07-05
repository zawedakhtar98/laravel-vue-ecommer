<?php

namespace App\Services;

use App\Models\ShippingAddress;
use App\Models\User;
use App\Exceptions\InsufficientStockException;
use App\Models\Product;
use App\Repositories\CartRepositoryInterface;
use App\Repositories\OrderItemRepositoryInterface;
use App\Repositories\OrderRepositoryInterface;
use App\Repositories\PaymentRepositoryInterface;
use App\Repositories\ProductRepositoryInterface;
use App\Repositories\ShippingAddressRepositoryInterface;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use PhpParser\Node\Stmt\TryCatch;
use Throwable;

class PaymentService
{
    public PaymentRepositoryInterface $paymentRepository;
    public ProductRepositoryInterface $productRepository;
    public CartRepositoryInterface $cartRepository;
    public OrderRepositoryInterface $orderRepository;
    public OrderItemRepositoryInterface $orderItemRepository;
    public ShippingAddressRepositoryInterface $shippingRepository;
    public RazorpayService $razorpay_service;
    public function __construct(
        PaymentRepositoryInterface $paymentRepository,
        ProductRepositoryInterface $productRepository,
        CartRepositoryInterface $cartRepository,
        OrderRepositoryInterface $orderRepository,
        OrderItemRepositoryInterface $orderItemRepository,
        ShippingAddressRepositoryInterface $shippingRepository,
        RazorpayService $razorpay_service
    ) {
        $this->paymentRepository = $paymentRepository;
        $this->productRepository = $productRepository;
        $this->cartRepository =  $cartRepository;
        $this->orderRepository = $orderRepository;
        $this->shippingRepository = $shippingRepository;
        $this->orderItemRepository = $orderItemRepository;
        $this->razorpay_service = $razorpay_service;
    }


    public function pay(User $user, ShippingAddress $shipAddress, string $payment_method)
    {
        try {
            // 1. Validate cart
            $cart = $this->cartRepository->getCartWithItem($user->id);
            if (!$cart || $cart->items->isEmpty()) {
                throw new Exception('Cart can\'t be empty!');
            }

            // 2. Validate shipping address belongs to this user
            $shippingAddress = $this->shippingRepository->findById($shipAddress->id, $user->id);
            if (!$shippingAddress) {
                throw new Exception('Invalid shipping address.');
            }

            $isOnline = $payment_method === 'online';

            // 3. Create order with stock validation & locking
            $order = $this->createOrder($user, $cart, $shippingAddress, $isOnline);

            // 4. Process payment based on method
            if ($isOnline) {
                $resp =  $this->processOnline($order, $cart, $user);
                return $resp;
            } else {
                $resp = $this->processCOD($order, $user);
                return $resp;
            }
        } catch (Throwable $th) {
            return [
                'status' => false,
                'message' => 'Something went wrong! ' . $th->getMessage(),
            ];
        }
    }

    /**
     * Create order with stock validation & locking
     * Shared logic for both COD and online payments
     */
    private function createOrder($user, $cart, $shippingAddress, $isOnline)
    {
        return DB::transaction(function () use ($user, $cart, $shippingAddress, $isOnline) {
            // Lock all product rows at once (prevents race condition)
            $productIds = $cart->items->pluck('product_id')->sort()->values()->toArray();
            $products = Product::whereIn('id', $productIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            // Check stock while rows are locked
            foreach ($cart->items as $item) {
                $product = $products->get($item->product_id);
                if (!$product || $product->stock < $item->quantity) {
                    throw new InsufficientStockException(
                        "'{$product?->name}' only has {$product?->stock} left"
                    );
                }
            }

            // Create order
            $order = $this->orderRepository->create([
                'user_id'          => $user->id,
                'shipping_address' => $shippingAddress,
                'total_amount'     => $cart->items->sum(fn($i) => $i->price * $i->quantity),
                'status'           => 'pending',
                'payment_method'   => $isOnline ? 'online' : 'cod',
                'created_at'       => Carbon::now(),
            ]);

            // Snapshot order items
            foreach ($cart->items as $item) {
                $this->orderItemRepository->create([
                    'order_id'   => $order->id,
                    'product_id' => $item->product_id,
                    'quantity'   => $item->quantity,
                    'price'      => $item->price,
                    'created_at' => Carbon::now()
                ]);
            }
            Log::info('create fun pay ser',[$order]);

            return $order;
        });
    }

    /**
     * Handle COD payment - deduct stock & clear cart immediately
     */
    private function processCOD($order, $user)
    {
        // Deduct stock for all items
        $cartItems = $this->cartRepository->getCartWithItem($user->id)->items;
        foreach ($cartItems as $item) {
            Product::where('id', $item->product_id)
                ->where('stock', '>=', $item->quantity)
                ->decrement('stock', $item->quantity);
        }

        // Clear cart
        $this->cartRepository->clearCart($user->id);

        // Update order status to confirmed
        $order->update(['status' => 'confirmed']);

        // Create payment record
        $this->paymentRepository->create([
            'order_id'     => $order->id,
            'amount'       => $order->total_amount,
            'payment_mode' => 'cod',
            'status'       => 'pending',
        ]);

        return [
            'type'     => 'cod',
            'order_id' => $order->id,
            'status'   => true,
            'message'  => 'Order placed successfully. Pay on delivery.',
        ];
    }

    /**
     * Handle online payment - create Razorpay order
     */
    private function processOnline($order, $cart, $user)
    {
        $amount = $cart->items->sum(fn($i) => $i->price * $i->quantity);
        $razorpayOrderResponse = $this->razorpay_service->createOrder($order->id, $amount);

        // Optionally clear cart after Razorpay order creation
        $this->cartRepository->clearCart($user->id);

        return [    
            'type'     => 'online',
            'order_id' => $order->id,
            'status'   => true,
            'message'  => 'Redirecting to payment gateway...',
            'razorpay' => $razorpayOrderResponse, // Include Razorpay details for frontend
        ];
    }

    public function verifyPayment(string $orderId, string $razorpayPaymentId, string $razorpayOrderId, string $signature): bool
    {
        return $this->razorpay_service->verifyPayment($orderId,$razorpayPaymentId,$razorpayOrderId,$signature);        
    }
    
}
