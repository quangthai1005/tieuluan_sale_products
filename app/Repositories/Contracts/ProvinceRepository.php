<?php

namespace App\Repositories\Contracts;

use App\Models\Province;
use App\Repositories\ProvinceRepositoryInterface;
use Illuminate\Foundation\Application;

class ProvinceRepository extends BaseRepository implements ProvinceRepositoryInterface
{
    public function __construct(Application $app)
    {
        parent::__construct($app);
    }

    public function model()
    {
        return Province::class;
    }
}
