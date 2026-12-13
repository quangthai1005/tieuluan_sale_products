<?php

namespace App\Repositories\Contracts;

use App\Models\Warehouse;
use App\Repositories\WarehouseRepositoryInterface;
use Illuminate\Foundation\Application;

class WarehouseRepository extends BaseRepository implements WarehouseRepositoryInterface
{
    public function __construct(Application $app)
    {
        parent::__construct($app);
    }

    public function model()
    {
        return Warehouse::class;
    }
}
