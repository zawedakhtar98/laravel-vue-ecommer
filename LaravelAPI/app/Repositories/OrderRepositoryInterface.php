<?php

namespace App\Repositories;

interface OrderRepositoryInterface
{
    public function create(array $data);
    public function findById(int $id);
    public function getByUserId(int $userId);
    public function markConfirm(int $orderId);
}
