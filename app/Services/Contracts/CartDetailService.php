<?php

namespace App\Services\Contracts;

use App\Repositories\CartDetailRepositoryInterface;
use App\Services\CartDetailServiceInterface;

class CartDetailService extends BaseService implements CartDetailServiceInterface
{
    protected $repository;

    public function __construct(CartDetailRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }
}
