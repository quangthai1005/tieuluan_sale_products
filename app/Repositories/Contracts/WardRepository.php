<?php

namespace App\Repositories\Contracts;

use App\Models\Ward;
use App\Repositories\WardRepositoryInterface;
use Illuminate\Foundation\Application;

class WardRepository extends BaseRepository implements WardRepositoryInterface
{
    public function __construct(Application $app)
    {
        parent::__construct($app);
    }

    public function model()
    {
        return Ward::class;
    }
}
