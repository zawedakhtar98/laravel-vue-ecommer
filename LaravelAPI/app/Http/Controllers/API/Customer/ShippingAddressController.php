<?php

namespace App\Http\Controllers\API\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\ShippingAddress;
use App\Helpers\ApiResponse;
use App\Services\ShippingAddressService;
use Throwable;

class ShippingAddressController extends Controller
{
    public ShippingAddressService $shippingAddressService;

    public function __construct(ShippingAddressService $shippingAddressService)
    {
        $this->shippingAddressService = $shippingAddressService;
    }

    public function index()
    {
        try {
            $userId = auth('api')->user()->id;
            $addresses = $this->shippingAddressService->getAllForUser($userId);
            return ApiResponse::success($addresses);
        } catch (Throwable $th) {
            return ApiResponse::error($th->getMessage());
        }
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'addressLine1' => 'required|string|max:255',
            'addressLine2' => 'nullable|string|max:255',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'pinCode' => 'required|string|max:20',
            'country' => 'required|string|max:100',
            'is_default' => 'nullable|boolean',
        ]);

        try {
            $userId = auth('api')->user()->id;
            $address = $this->shippingAddressService->storeAddress($validated, $userId);

            return ApiResponse::success($address, 'Address saved successfully');
        } catch (Throwable $th) {
            return ApiResponse::error($th->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $userId = auth('api')->user()->id;
            $this->shippingAddressService->deleteAddress($id, $userId);
            return ApiResponse::success(null, 'Address deleted successfully');
        } catch (Throwable $th) {
            if ($th->getMessage() === 'Address not found') {
                return ApiResponse::error('Address not found', 404);
            }
            return ApiResponse::error($th->getMessage());
        }
    }
}
