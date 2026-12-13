<?php

namespace App\Services\Contracts;

use App\Repositories\RoleRepositoryInterface;
use App\Services\RoleServiceInterface;

class RoleService extends BaseService implements RoleServiceInterface
{
    protected $repository;

    public function __construct(RoleRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }
}
