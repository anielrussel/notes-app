<?php

namespace App\Services;

use App\Http\Requests\User\UpdateUserRequest;
use App\Models\User;
use App\Repositories\Contracts\IUserRepositoryInterface;
use Illuminate\Http\Request;

class UserService
{
    public function __construct(private IUserRepositoryInterface $userRepository) {}

    public function getAllUsers(Request $request)
    {
        $filters = $request->only(['name', 'email']);

        $users = $this->userRepository->getAll($filters);

        return $users;
    }

    public function getSingleUser(User $user)
    {
        $existingUser = $this->userRepository->getSingle($user);

        return $existingUser;
    }

    public function updateUser(UpdateUserRequest $request, User $user)
    {
        $updatedUser = $this->userRepository->update($request, $user);

        return $updatedUser;
    }

    public function deleteUser(User $user)
    {
        $userToBeDeleted = $this->userRepository->delete($user);

        return $userToBeDeleted;
    }
}
