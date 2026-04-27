<?php

namespace App\Repositories\Contracts;

use App\Models\User;

interface UserRepositoryInterface
{
    public function getAll(array $filters = []);

    public function getSingle(User $user);

    public function create(array $data);

    public function update(array $data, User $user);

    public function delete(User $user);
}
