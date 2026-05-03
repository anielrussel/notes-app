<?php

namespace App\Repositories;

use App\Filters\NoteFilter;
use App\Models\Note;
use App\Repositories\Contracts\NoteRepositoryInterface;

class NoteRepository implements NoteRepositoryInterface
{
    public function getAll(int $userId, array $filters = [])
    {
        $query = Note::query()->where('user_id', $userId);

        $query = (new NoteFilter($filters)->apply($query));

        return $query->latest()->paginate()->withQueryString();
    }

    public function getSingle(int $userId, int $noteId)
    {
        return Note::where('id', $noteId)
            ->where('user_id', $userId)
            ->firstOrFail();
    }

    public function create(array $data)
    {
        return Note::create($data);
    }

    public function update(int $userId, int $noteId, array $data)
    {
        $note = Note::where('id', $noteId)
            ->where('user_id', $userId)
            ->firstOrFail();

        $note->update($data);

        return $note->refresh();
    }

    public function delete(int $userId, int $noteId)
    {
        $note = Note::where('user_id', $userId)
            ->where('id', $noteId)
            ->firstOrFail();

        $note->delete();

        return true;
    }
}
