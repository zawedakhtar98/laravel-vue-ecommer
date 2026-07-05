<?php

namespace App\Http\Controllers\API\Customer;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Repositories\ShippingAddressRepositoryInterface;
use App\Services\PaymentService;
use App\Services\ShippingAddressService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;

class PaymentController extends Controller
{
    public PaymentService $paymentService;
    public ShippingAddressService $shippingAddressService;

    public function __construct(PaymentService $paymentService,ShippingAddressService $shippingAddressService)
    {
        $this->paymentService = $paymentService;
        $this->shippingAddressService = $shippingAddressService;
    }

    public function makePayment(Request $request)
    {
        $request->validate([
            'shipping_address_id'=>'required',
            'payment_method'=>'required',                        
        ]);
        try{
            $payment_method = ($request->payment_method=='cod') ? 'cod' : 'online';
            $shippingAddress = $this->shippingAddressService->findById($request->shipping_address_id,auth('api')->id());            
            $resp = $this->paymentService->pay(auth('api')->user(),$shippingAddress,$payment_method);
            return ApiResponse::success($resp);
        }
        catch(Throwable $th){
            Log::info('pay',[$th->getTraceAsString()]);
            return ApiResponse::error($th->getMessage());
        }
    }

     public function verifyPayment(Request $request)
    {
        $request->validate([
            'order_id'   => 'required',
            'razorpay_order_id'   => 'required|string',
            'razorpay_payment_id' => 'required|string',
            'razorpay_signature'  => 'required|string',
        ]);

        Log::info('verifyPayment pay cont',$request->all());

        $success = $this->paymentService->verifyPayment(
            $request->order_id,
            $request->razorpay_payment_id,
            $request->razorpay_order_id,    
            $request->razorpay_signature
        );

        if (!$success) {
            return ApiResponse::error('Payment verification failed.');
        }
        return ApiResponse::success([],'Payment verified successfully.');
    }

   }
