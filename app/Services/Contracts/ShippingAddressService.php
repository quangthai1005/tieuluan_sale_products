<?php

namespace App\Services\Contracts;

use App\Repositories\ShippingAddressRepositoryInterface;
use App\Services\ShippingAddressServiceInterface;

class ShippingAddressService extends BaseService implements ShippingAddressServiceInterface
{
    protected $repository;

    public function __construct(ShippingAddressRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }
}
