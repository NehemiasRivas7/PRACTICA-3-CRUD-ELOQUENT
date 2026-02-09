<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;


class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $users = User::query()
            ->when(
                $request->has('username'),
                fn($query) => $query->where(
                    'username',
                    'like',
                    '%' . $request->input('username') . '%'
                )
            )
            ->when(
                $request->has('email'),
                fn($query) => $query->where(
                    'email',
                    'like',
                    '%' . $request->input('email') . '%'
                )
            )
            ->when(
                $request->has('is_trashed'),
                fn($query) =>
                $request->input('is_trashed') === 'true' ?
                    $query->onlyTrashed() : $query->withTrashed()
            )
            ->get();

        return UserResource::collection($users);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreUserRequest $request)
    {
        $data = $request->validated();
        $data['password'] = Str::random(8);

        $user = User::create($data);

        return response(UserResource::make($user), 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        return UserResource::make($user);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateUserRequest $request, User $user)
    {
        $user->update($request->validated());


        return UserResource::make($user);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        $user->delete();

        $mensaje = "El usuario " . $user->name . " " . $user->lastname . " (id: " . $user->id . ") ha sido eliminado satisfactoriamente.";

        return response()->json(['message' => $mensaje], 200);
    }

    /**
     * Restore the soft deleted User
     */
    public function restore(int $id)
    {
        $user = User::withTrashed($id)->find($id);

        if ($user->trashed()) {
            $user->restore();
            return response()->json(['message' => 'Usuario restaurado correctamente.'], 200);
        } else {
            return response()->json(['message' => 'El usuario no existe entre los eliminados'], 404);
        }
    }
}
