<?php

namespace App\Services\Contracts;

use App\Repositories\UserRepositoryInterface;
use App\Services\UserServiceInterface;
use Illuminate\Support\Facades\Hash;

class UserService extends BaseService implements UserServiceInterface
{
    protected $repository;

    public function __construct(UserRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function updateProfile(int $userId, array $data): bool
    {
        $this->repository->update([
            'phone' => $data['phone'] ?? null,
            'address' => $data['address'] ?? null,
        ], $userId);

        return true;
    }

    public function changePassword(int $userId, string $currentPassword, string $newPassword): bool
    {
        $user = $this->repository->find($userId);

        if (!Hash::check($currentPassword, $user->password)) {
            return false;
        }

        $this->repository->update(['password' => $newPassword], $userId);

        return true;
    }

    public function resetPassword(string $email, string $newPassword): bool
    {
        $user = $this->repository->findByField('email', $email)->first();

        if (!$user) {
            return false;
        }

        $this->repository->update(['password' => $newPassword], $user->id);

        return true;
    }
}
