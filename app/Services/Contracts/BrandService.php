<?php

namespace App\Services\Contracts;

use App\Repositories\BrandRepositoryInterface;
use App\Services\BrandServiceInterface;

class BrandService extends BaseService implements BrandServiceInterface
{
    protected $repository;

    public function __construct(BrandRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }
}
