<?php

namespace App\Services\Contracts;

use App\Repositories\UserRepositoryInterface;
use App\Services\UserServiceInterface;

class UserService extends BaseService implements UserServiceInterface
{
    protected $repository;

    public function __construct(UserRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }
}
