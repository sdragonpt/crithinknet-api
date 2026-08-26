<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;

// Todo este controller vive atrás do middleware 'admin' (ver routes/api.php)
// — é o "backoffice" pedido: só quem já é admin chega aqui.
class UserController extends Controller
{
    // GET /api/admin/users?search=
    public function index(Request $request)
    {
        $query = User::query()->latest();

        if ($search = $request->string('search')->trim()->value()) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%");
            });
        }

        return UserResource::collection($query->paginate($request->integer('limit', 20)));
    }

    public function show(User $user)
    {
        return new UserResource($user);
    }

    // PATCH /api/admin/users/{user} — hoje só serve para promover/despromover
    // (mudar "role"); dá para alargar a outros campos no futuro.
    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'role' => ['sometimes', 'required', 'in:admin,user'],
            'is_verified' => ['sometimes', 'required', 'boolean'],
            'name' => ['sometimes', 'required', 'string', 'max:255'],
        ]);

        // Proteção simples: um admin não se consegue despromover a si próprio
        // por engano e ficar todos sem acesso ao backoffice.
        if (($data['role'] ?? null) === 'user' && $user->id === $request->user()->id) {
            abort(422, 'Não podes remover o teu próprio acesso de administrador.');
        }

        $user->update($data);

        return new UserResource($user);
    }

    // DELETE /api/admin/users/{user}
    public function destroy(Request $request, User $user)
    {
        if ($user->id === $request->user()->id) {
            abort(422, 'Não podes apagar a tua própria conta por aqui.');
        }

        $user->delete();

        return response()->json(null, 204);
    }
}
