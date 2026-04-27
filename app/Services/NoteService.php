<?php

namespace App\Services;

use App\Models\Note;
use App\Repositories\Contracts\NoteRepositoryInterface;
use Illuminate\Http\Request;

class NoteService
{
    public function __construct(private NoteRepositoryInterface $noteRepository) {}

    public function getAllNotes(Request $request)
    {
        $filters = $request->only(['title']);

        return $this->noteRepository->getAll($filters);
    }

    public function getSingleNote(Note $note)
    {
        return $this->noteRepository->getSingle($note);
    }

    public function createNote(array $data)
    {
        return $this->noteRepository->create($data);
    }

    public function updateNote(array $data, Note $note)
    {
        return $this->noteRepository->update($data, $note);
    }

    public function deleteNote(Note $note)
    {
        return $this->noteRepository->delete($note);
    }
}
