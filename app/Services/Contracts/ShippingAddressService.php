<?php

namespace App\Services\Contracts;

use App\Models\ShippingAddress;
use App\Repositories\ShippingAddressRepositoryInterface;
use App\Services\ShippingAddressServiceInterface;

class ShippingAddressService extends BaseService implements ShippingAddressServiceInterface
{
    protected $repository;

    public function __construct(ShippingAddressRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function getByCustomer(int $customerId)
    {
        return ShippingAddress::with(['province', 'district', 'ward'])
            ->where('customer_id', $customerId)
            ->orderByDesc('is_default')
            ->orderByDesc('id')
            ->get();
    }

    public function findForCustomer(int $customerId, int $addressId): ?ShippingAddress
    {
        return ShippingAddress::with(['province', 'district', 'ward'])
            ->where('customer_id', $customerId)
            ->where('id', $addressId)
            ->first();
    }

    public function storeForCustomer(int $customerId, array $data): ShippingAddress
    {
        $hasAddress = ShippingAddress::where('customer_id', $customerId)->exists();
        $isDefault = $hasAddress ? false : true;

        if ($isDefault) {
            ShippingAddress::where('customer_id', $customerId)->update(['is_default' => false]);
        }

        return ShippingAddress::create([
            'customer_id' => $customerId,
            'province_id' => $data['province_id'] ?? null,
            'district_id' => $data['district_id'] ?? null,
            'ward_id' => $data['ward_id'] ?? null,
            'full_name' => $data['full_name'],
            'email' => $data['email'] ?? null,
            'address' => $data['address'] ?? null,
            'telephone' => $data['telephone'] ?? null,
            'is_default' => $isDefault,
        ]);
    }
}
