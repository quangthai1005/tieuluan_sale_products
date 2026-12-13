<?php

namespace App\Repositories\Contracts;

use App\Models\District;
use App\Repositories\DistrictRepositoryInterface;
use Illuminate\Foundation\Application;

class DistrictRepository extends BaseRepository implements DistrictRepositoryInterface
{
    public function __construct(Application $app)
    {
        parent::__construct($app);
    }

    public function model()
    {
        return District::class;
    }
}
