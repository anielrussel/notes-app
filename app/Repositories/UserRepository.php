<?php

namespace App\Repositories;

use App\Filters\UserFilter;
use App\Repositories\Contracts\UserRepositoryInterface;
use App\Models\User;

class UserRepository implements UserRepositoryInterface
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

    public function create(array $data)
    {
        throw new \Exception('Not implemented');
    }

    public function update(array $data, User $user)
    {
        $user->update($data);

        return $user->refresh();
    }

    public function delete(User $user)
    {
        $user->delete();

        return true;
    }
}
