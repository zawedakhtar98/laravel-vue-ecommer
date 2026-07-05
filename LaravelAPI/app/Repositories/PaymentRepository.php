<?php

namespace App\Repositories;

use App\Models\Payment;
use Override;

class PaymentRepository implements PaymentRepositoryInterface{

    public function  create(array $data): Payment
    {
        return Payment::create($data);
    }

    public function updateStatus(int $id, string $status)
    {
        return Payment::where('id',$id)->update(['status'=>$status]);
    }

    public function findByOrderId(string $orderId): ?Payment
    {
        return Payment::where('order_id',$orderId)->first();
    }

    public function markFailed(string $orderId,string $gatewayOrderId,string $gatewayPaymentId=''): bool
    {
        return (bool) Payment::where(['order_id'=>$orderId,'gateway_order_id'=>$gatewayOrderId])->update(['status'=>'failed','gateway_payment_id'=>$gatewayPaymentId]);
    }

    public function markPaid(string $orderId,string $gatewayOrderId,string $gatewayPaymentId=''): bool
    {
        return (bool) Payment::where(['order_id'=>$orderId,'gateway_order_id'=>$gatewayOrderId])->update(['status'=>'paid','gateway_payment_id'=>$gatewayPaymentId]);
    }
}


