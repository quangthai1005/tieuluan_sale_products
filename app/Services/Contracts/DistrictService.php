<?php

namespace App\Services\Contracts;

use App\Repositories\DistrictRepositoryInterface;
use App\Services\DistrictServiceInterface;

class DistrictService extends BaseService implements DistrictServiceInterface
{
    protected $repository;

    public function __construct(DistrictRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }
}
