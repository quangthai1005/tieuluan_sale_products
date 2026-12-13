<?php

namespace App\Services\Contracts;

use App\Repositories\OrderDetailRepositoryInterface;
use App\Services\OrderDetailServiceInterface;

class OrderDetailService extends BaseService implements OrderDetailServiceInterface
{
    protected $repository;

    public function __construct(OrderDetailRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }
}
