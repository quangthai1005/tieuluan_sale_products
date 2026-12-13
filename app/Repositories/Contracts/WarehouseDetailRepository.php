<?php

namespace App\Repositories\Contracts;

use App\Models\WarehouseDetail;
use App\Repositories\WarehouseDetailRepositoryInterface;
use Illuminate\Foundation\Application;

class WarehouseDetailRepository extends BaseRepository implements WarehouseDetailRepositoryInterface
{
    public function __construct(Application $app)
    {
        parent::__construct($app);
    }

    public function model()
    {
        return WarehouseDetail::class;
    }
}
