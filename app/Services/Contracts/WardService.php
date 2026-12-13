<?php

namespace App\Services\Contracts;

use App\Repositories\WardRepositoryInterface;
use App\Services\WardServiceInterface;

class WardService extends BaseService implements WardServiceInterface
{
    protected $repository;

    public function __construct(WardRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }
}
