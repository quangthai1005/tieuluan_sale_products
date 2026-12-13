<?php

namespace App\Repositories\Contracts;

use App\Models\User;
use App\Repositories\UserRepositoryInterface;
use Illuminate\Foundation\Application;

class UserRepository extends BaseRepository implements UserRepositoryInterface
{
    public function __construct(Application $app)
    {
        parent::__construct($app);
    }

    public function model()
    {
        return User::class;
    }
}
