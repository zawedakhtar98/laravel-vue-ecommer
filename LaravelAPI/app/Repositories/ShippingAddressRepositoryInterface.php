<?php

namespace App\Repositories;

interface ShippingAddressRepositoryInterface
{
    public function getByUserId(int $userId);
    public function findById(int $id, int $userId);
    public function create(array $data);
    public function update(int $id, int $userId, array $data);
    public function delete(int $id, int $userId);
    public function clearDefault(int $userId);
}
