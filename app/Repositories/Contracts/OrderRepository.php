<?php

namespace App\Repositories\Contracts;

use App\Models\Order;
use App\Repositories\OrderRepositoryInterface;
use Illuminate\Foundation\Application;

class OrderRepository extends BaseRepository implements OrderRepositoryInterface
{
    public function __construct(Application $app)
    {
        parent::__construct($app);
    }

    public function model()
    {
        return Order::class;
    }
}
