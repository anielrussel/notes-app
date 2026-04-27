<?php

namespace App\Repositories\Contracts;

use App\Models\Note;

interface NoteRepositoryInterface
{
    public function getAll(array $filters = []);

    public function getSingle(Note $note);

    public function create(array $data);

    public function update(array $data, Note $note);

    public function delete(Note $note);
}
