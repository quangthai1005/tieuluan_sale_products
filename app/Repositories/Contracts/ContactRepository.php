<?php

namespace App\Repositories\Contracts;

use App\Models\Contact;
use App\Repositories\ContactRepositoryInterface;
use Illuminate\Foundation\Application;

class ContactRepository extends BaseRepository implements ContactRepositoryInterface
{
    public function __construct(Application $app)
    {
        parent::__construct($app);
    }

    public function model()
    {
        return Contact::class;
    }
}
