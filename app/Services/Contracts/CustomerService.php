<?php

namespace App\Services\Contracts;

use App\Repositories\CustomerRepositoryInterface;
use App\Services\CustomerServiceInterface;
use Illuminate\Support\Facades\Hash;

class CustomerService extends BaseService implements CustomerServiceInterface
{
    protected $repository;

    public function __construct(CustomerRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function updateProfile(int $customerId, array $data): bool
    {
        $this->repository->update([
            'phone' => $data['phone'] ?? null,
            'address' => $data['address'] ?? null,
        ], $customerId);

        return true;
    }

    public function changePassword(int $customerId, string $currentPassword, string $newPassword): bool
    {
        $customer = $this->repository->find($customerId);

        if (!Hash::check($currentPassword, $customer->password)) {
            return false;
        }

        $this->repository->update(['password' => $newPassword], $customerId);

        return true;
    }

    public function resetPassword(string $email, string $newPassword): bool
    {
        $customer = $this->repository->findByField('email', $email)->first();

        if (!$customer) {
            return false;
        }

        $this->repository->update(['password' => $newPassword], $customer->id);

        return true;
    }
}
