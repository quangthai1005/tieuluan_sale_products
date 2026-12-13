<?php

namespace App\Repositories\Contracts;

use App\Models\Role;
use App\Repositories\RoleRepositoryInterface;
use Illuminate\Foundation\Application;

class RoleRepository extends BaseRepository implements RoleRepositoryInterface
{
    public function __construct(Application $app)
    {
        parent::__construct($app);
    }

    public function model()
    {
        return Role::class;
    }
}
