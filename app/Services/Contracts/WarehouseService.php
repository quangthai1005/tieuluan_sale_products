<?php

namespace App\Services\Contracts;

use App\Repositories\WarehouseRepositoryInterface;
use App\Services\WarehouseServiceInterface;

class WarehouseService extends BaseService implements WarehouseServiceInterface
{
    protected $repository;

    public function __construct(WarehouseRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }
}
