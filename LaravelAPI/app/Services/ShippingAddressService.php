<?php

namespace App\Services;

use App\Http\Resources\ShippingAddressResource;
use App\Repositories\ShippingAddressRepositoryInterface;

class ShippingAddressService
{
    public ShippingAddressRepositoryInterface $shippingAddressRepository;

    public function __construct(ShippingAddressRepositoryInterface $shippingAddressRepository)
    {
        $this->shippingAddressRepository = $shippingAddressRepository;
    }

    public function findById(int $shippingId, int $userId){
        return $this->shippingAddressRepository->findById($shippingId,$userId);
        return ShippingAddressResource::make($address);
    }

    public function getAllForUser(int $userId)
    {
        $user_address = $this->shippingAddressRepository->getByUserId($userId);
        return ShippingAddressResource::collection($user_address);
    }

    public function storeAddress(array $data, int $userId)
    {
        if (!empty($data['is_default'])) {
            $this->shippingAddressRepository->clearDefault($userId);
        }

        $data['user_id'] = $userId;
        $data['address_line_1'] = $data['addressLine1'];
        $data['address_line_2'] = $data['addressLine2'];
        $data['postal_code'] = $data['pinCode'];
        return $this->shippingAddressRepository->create($data);
    }

    public function deleteAddress(int $id, int $userId)
    {
        $address = $this->shippingAddressRepository->findById($id, $userId);
        if (!$address) {
            throw new \Exception('Address not found');
        }

        return $this->shippingAddressRepository->delete($id, $userId);
    }
}
