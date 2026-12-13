<?php

namespace App\Repositories\Contracts;

use App\Models\OrderDetail;
use App\Repositories\OrderDetailRepositoryInterface;
use Illuminate\Foundation\Application;

class OrderDetailRepository extends BaseRepository implements OrderDetailRepositoryInterface
{
    public function __construct(Application $app)
    {
        parent::__construct($app);
    }

    public function model()
    {
        return OrderDetail::class;
    }
}
