<?php 

namespace App\Repositories;

use App\Models\Payment;

interface PaymentRepositoryInterface{

    public function create(array $data):Payment;
    public function updateStatus(int $id,string $status);
    public function findByOrderId(string $orderId): ?Payment;
    public function markPaid(string $orderId, string $gatewayOrderId, string $gatewayPaymentId = ''): bool;
    public function markFailed(string $orderId, string $gatewayOrderId, string $gatewayPaymentId = ''): bool;

}

?>