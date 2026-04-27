<?php

namespace App\Repositories;

use App\Filters\NoteFilter;
use App\Models\Note;
use App\Repositories\Contracts\NoteRepositoryInterface;

class NoteRepository implements NoteRepositoryInterface
{
    public function getAll(array $filters = [])
    {
        $query = Note::query();

        $query = (new NoteFilter($filters)->apply($query));

        return $query->latest()->paginate()->withQueryString();
    }

    public function getSingle(Note $note)
    {
        return $note;
    }

    public function create(array $data)
    {
        return Note::create($data);
    }

    public function update(array $data, Note $note)
    {
        $note->update($data);

        return $note->refresh();
    }

    public function delete(Note $note)
    {
        $note->delete();

        return true;
    }
}
