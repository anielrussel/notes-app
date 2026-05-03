<?php

namespace App\Services;

use App\Repositories\Contracts\NoteRepositoryInterface;

class NoteService
{
    public function __construct(private NoteRepositoryInterface $noteRepository) {}

    public function getAllNotes(int $userId, array $filters)
    {
        return $this->noteRepository->getAll($userId, $filters);
    }

    public function getSingleNote(int $userId, int $id)
    {
        return $this->noteRepository->getSingle($userId, $id);
    }

    public function createNote(int $userId, array $data)
    {
        $data['user_id'] = $userId;
        $data['content'] = $data['content'] ?? '';
        $data['category'] = $data['category'] ?? '';
        return $this->noteRepository->create($data);
    }

    public function updateNote(int $userId, int $id, array $data)
    {
        $data['content'] = $data['content'] ?? '';
        $data['category'] = $data['category'] ?? '';
        return $this->noteRepository->update($userId, $id, $data);
    }

    public function deleteNote(int $userId, int $id)
    {
        return $this->noteRepository->delete($userId, $id);
    }
}
