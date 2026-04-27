<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Http\Request;

class UserService
{
    public function __construct(private UserRepositoryInterface $userRepository) {}

    public function getAllUsers(Request $request)
    {
        $filters = $request->only(['name', 'email']);

        return $this->userRepository->getAll($filters);
    }

    public function getSingleUser(User $user)
    {
        return $this->userRepository->getSingle($user);
    }

    public function updateUser(array $data, User $user)
    {
        return $this->userRepository->update($data, $user);
    }

    public function deleteUser(User $user)
    {
        return $this->userRepository->delete($user);
    }
}
