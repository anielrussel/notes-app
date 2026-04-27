<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\UpdateUserRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function __construct(private UserService $userService) {}

    public function index(Request $request)
    {
        $users = $this->userService->getAllUsers($request);

        return UserResource::collection($users);
    }

    public function show(User $user)
    {
        $existingUser = $this->userService->getSingleUser($user);

        return new UserResource($existingUser);
    }

    public function update(UpdateUserRequest $request, User $user)
    {
        $data = $request->validated();

        $user = $this->userService->updateUser($data, $user);

        return new UserResource($user);
    }

    public function destroy(User $user)
    {
        $userToBeDeleted = $this->userService->deleteUser($user);

        return response()->noContent();
    }
}
