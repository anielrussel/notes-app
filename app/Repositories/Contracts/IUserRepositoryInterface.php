<?php

namespace App\Repositories\Contracts;

use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Requests\User\UpdateUserRequest;
use App\Models\User;

interface IUserRepositoryInterface
{
    public function getAll(array $filters = []);

    public function getSingle(User $user);

    public function create(RegisterRequest $request);

    public function update(UpdateUserRequest $request, User $user);

    public function delete(User $user);
}
