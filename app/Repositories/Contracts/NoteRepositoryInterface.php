<?php

namespace App\Repositories\Contracts;

use App\Models\Note;

interface NoteRepositoryInterface
{
    public function getAll(int $userId, array $filters = []);

    public function getSingle(int $userId, int $noteId);

    public function create(array $data);

    public function update(int $userId, int $noteId, array $data);

    public function delete(int $userId, int $noteId);
}
