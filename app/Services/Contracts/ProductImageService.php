<?php

namespace App\Services\Contracts;

use App\Repositories\ProductImageRepositoryInterface;
use App\Services\ProductImageServiceInterface;

class ProductImageService extends BaseService implements ProductImageServiceInterface
{
    protected $repository;

    public function __construct(ProductImageRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }
}
