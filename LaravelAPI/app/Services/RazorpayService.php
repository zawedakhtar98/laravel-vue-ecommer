<?php

namespace App\Services;

use App\Repositories\OrderRepositoryInterface;
use App\Repositories\PaymentRepositoryInterface;
use Exception;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class RazorpayService
{
    protected string $keyId;
    protected string $keySecret;
    protected string $baseUrl;
    protected PaymentRepositoryInterface $payment_repository;
    protected OrderRepositoryInterface $order_repository;
    public function __construct(PaymentRepositoryInterface $payment_repository,OrderRepositoryInterface $order_repository)
    {
        $this->payment_repository = $payment_repository;
        $this->keyId  = config('razorpay.key_id');
        $this->keySecret  = config('razorpay.key_secret');
        $this->baseUrl  = config('razorpay.base_url');
        $this->order_repository = $order_repository;
    }

    public function createOrder(int $orderId, float $amount, string $currency = 'INR', array $meta = [])
    {
        $response = Http::withBasicAuth($this->keyId, $this->keySecret)
            ->post("{$this->baseUrl}/orders", [
                'amount'   => (int) ($amount * 100), // paise
                'currency' => $currency,
                'receipt'  => 'receipt_' . uniqid(),
            ]);

        if ($response->failed()) {
            Log::error('Razorpay order creation failed', $response->json());
            throw new Exception('Failed to create razorpay order');
        }

        $RazorpayOrder = $response->json();

        $this->payment_repository->create([
            'order_id' => $orderId,
            'amount' => $amount,
            'gateway_order_id' => $RazorpayOrder['id'],
            'currency' => $currency,
            'status' => 'created',
            'gateway_response'=>json_encode($RazorpayOrder),
        ]);

        return [
            'order_id'=>$orderId,// order table primary id
            'key_id'            => config('razorpay.key_id'),  
            'razorpay_order_id' => $RazorpayOrder['id'],// razorpay order id
            'amount'            => $RazorpayOrder['amount'],
            'currency'          => $RazorpayOrder['currency'],
        ];
    }

    public function verifyPayment(string $orderId, string $razorpayPaymentId, string $razorpayOrderId='', string $signature) //:bool
    {
        $expectedSignature = hash_hmac('sha256', $razorpayOrderId . '|' . $razorpayPaymentId, $this->keySecret);

        if (!hash_equals($expectedSignature, $signature)) {
            $this->payment_repository->markFailed($orderId, $razorpayOrderId, $razorpayPaymentId);
            return false;
        }

        $this->payment_repository->markPaid($orderId, $razorpayOrderId, $razorpayPaymentId);
        $this->order_repository->markConfirm($orderId);
        return true;
    }

    public function fetchPayment(string $razorpayPaymentId): array
    {
        $response = Http::withBasicAuth($this->keyId, $this->keySecret)
            ->get("{$this->baseUrl}/payments/{$razorpayPaymentId}");
        if ($response->failed()) {
            throw new Exception('Failed to fetch payment details.');
        }

        return $response->json();
    }
}

