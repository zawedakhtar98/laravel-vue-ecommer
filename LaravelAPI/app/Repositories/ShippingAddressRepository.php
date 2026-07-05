<?php

namespace App\Repositories;

use App\Models\ShippingAddress;

class ShippingAddressRepository implements ShippingAddressRepositoryInterface
{
    public function getByUserId(int $userId)
    {
        return ShippingAddress::where('user_id', $userId)->get();
    }

    public function findById(int $id, int $userId)
    {
        return ShippingAddress::where('id', $id)->where('user_id', $userId)->first();
    }

    public function create(array $data)
    {
        return ShippingAddress::create($data);
    }

    public function update(int $id, int $userId, array $data)
    {
        $address = $this->findById($id, $userId);
        if ($address) {
            $address->update($data);
            return $address;
        }
        return null;
    }

    public function delete(int $id, int $userId)
    {
        $address = $this->findById($id, $userId);
        if ($address) {
            return $address->delete();
        }
        return false;
    }

    public function clearDefault(int $userId)
    {
        return ShippingAddress::where('user_id', $userId)->update(['is_default' => false]);
    }
}
