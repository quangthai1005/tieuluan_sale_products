<?php

namespace App\Services\Contracts;

use App\Repositories\ProvinceRepositoryInterface;
use App\Services\ProvinceServiceInterface;

class ProvinceService extends BaseService implements ProvinceServiceInterface
{
    protected $repository;

    public function __construct(ProvinceRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }
}
