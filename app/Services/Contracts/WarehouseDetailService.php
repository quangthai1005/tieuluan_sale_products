<?php

namespace App\Services\Contracts;

use App\Repositories\WarehouseDetailRepositoryInterface;
use App\Services\WarehouseDetailServiceInterface;

class WarehouseDetailService extends BaseService implements WarehouseDetailServiceInterface
{
    protected $repository;

    public function __construct(WarehouseDetailRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }
}
