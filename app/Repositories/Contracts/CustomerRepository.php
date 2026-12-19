<?php

namespace App\Repositories\Contracts;

use App\Models\Customer;
use App\Repositories\CustomerRepositoryInterface;
use Illuminate\Foundation\Application;

class CustomerRepository extends BaseRepository implements CustomerRepositoryInterface
{
    public function __construct(Application $app)
    {
        parent::__construct($app);
    }

    public function model()
    {
        return Customer::class;
    }
}
