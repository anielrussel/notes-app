<?php

namespace App\Repositories;

use App\Filters\UserFilter;
use App\Repositories\Contracts\IUserRepositoryInterface;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Requests\User\UpdateUserRequest;
use App\Models\User;

class UserRepository implements IUserRepositoryInterface
{
    public function getAll(array $filters = [])
    {
        $query = User::query();

        $query = (new UserFilter($filters)->apply($query));

        return $query->latest()->paginate()->withQueryString();
    }

    public function getSingle(User $user)
    {
        return $user;
    }

    public function create(RegisterRequest $request)
    {
        throw new \Exception('Not implemented');
    }

    public function update(UpdateUserRequest $request, User $user)
    {
        $user->update([
            'name' => $request->name,
            'email' => $request->email
        ]);

        return $user;
    }

    public function delete(User $user)
    {
        $user->delete();

        return $user;
    }
}
