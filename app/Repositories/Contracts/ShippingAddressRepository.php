<?php

namespace App\Repositories\Contracts;

use App\Models\ShippingAddress;
use App\Repositories\ShippingAddressRepositoryInterface;
use Illuminate\Foundation\Application;

class ShippingAddressRepository extends BaseRepository implements ShippingAddressRepositoryInterface
{
    public function __construct(Application $app)
    {
        parent::__construct($app);
    }

    public function model()
    {
        return ShippingAddress::class;
    }
}
