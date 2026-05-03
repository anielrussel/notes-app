<?php

namespace App\Http\Controllers\Note;

use App\Http\Controllers\Controller;
use App\Http\Requests\Note\StoreNoteRequest;
use App\Http\Requests\Note\UpdateNoteRequest;
use App\Http\Resources\NoteResource;
use App\Models\Note;
use App\Services\NoteService;
use Illuminate\Http\Request;

class NoteController extends Controller
{
    public function __construct(private NoteService $noteService) {}
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $userId = $request->user()->id;
        $filters = $request->only(['title', 'tags', 'category']);
        $notes = $this->noteService->getAllNotes($userId, $filters);

        return NoteResource::collection($notes);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreNoteRequest $request)
    {
        $data = $request->validated();
        $userId = $request->user()->id;
        $note = $this->noteService->createNote($userId, $data);

        return new NoteResource($note);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, int $id)
    {
        $userId = $request->user()->id;
        $note = $this->noteService->getSingleNote($userId, $id);

        return new NoteResource($note);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateNoteRequest $request, int $id)
    {
        $userId = $request->user()->id;
        $data = $request->validated();

        $updatedNote = $this->noteService->updateNote($userId, $id, $data);

        return new NoteResource($updatedNote);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, int $id)
    {
        $userId = $request->user()->id;
        $this->noteService->deleteNote($userId, $id);

        return response()->noContent();
    }
}
