<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePublicationRequest;
use App\Http\Requests\UpdatePublicationRequest;
use App\Http\Resources\PublicationResource;
use App\Models\Publication;
use Illuminate\Http\Request;
use Laravel\Sanctum\PersonalAccessToken;

class PublicationController extends Controller
{
    // Estas rotas (index/show) são públicas — não passam pelo middleware
    // auth:sanctum, por isso $request->user() vem sempre null, mesmo que
    // venha um token válido no header. Para ainda assim sabermos "és admin?"
    // quando um token É enviado, resolvemos o dono do token manualmente
    // aqui, sem obrigar toda a gente a autenticar-se só para ler.
    private function authenticatedUser(Request $request): ?\App\Models\User
    {
        $token = $request->bearerToken();
        if (! $token) {
            return null;
        }

        return PersonalAccessToken::findToken($token)?->tokenable;
    }

    // GET /api/publications?search=&page=
    // Público só vê publicadas; um admin autenticado vê tudo (incl. rascunhos).
    public function index(Request $request)
    {
        $query = Publication::query()->withCount('comments')->with('user')->latest('published_at');

        if (! $this->authenticatedUser($request)?->isAdmin()) {
            $query->published();
        }

        if ($search = $request->string('search')->trim()->value()) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")->orWhere('excerpt', 'like', "%{$search}%");
            });
        }

        $publications = $query->paginate($request->integer('limit', 20));

        return PublicationResource::collection($publications);
    }

    // GET /api/publications/{publication}
    public function show(Request $request, Publication $publication)
    {
        if ($publication->status !== 'published' && ! $this->authenticatedUser($request)?->isAdmin()) {
            abort(404);
        }

        return new PublicationResource($publication->load('user')->loadCount('comments'));
    }

    // POST /api/publications — só admins (ver PublicationPolicy + Gate::before)
    public function store(StorePublicationRequest $request)
    {
        $this->authorize('create', Publication::class);

        $publication = $request->user()->publications()->create([
            ...$request->validated(),
            'published_at' => $request->input('status') === 'published' ? now() : null,
        ]);

        return new PublicationResource($publication->load('user'));
    }

    // PATCH /api/publications/{publication}
    public function update(UpdatePublicationRequest $request, Publication $publication)
    {
        $this->authorize('update', $publication);

        $data = $request->validated();
        if (($data['status'] ?? null) === 'published' && $publication->status !== 'published') {
            $data['published_at'] = now();
        }

        $publication->update($data);

        return new PublicationResource($publication->load('user'));
    }

    // DELETE /api/publications/{publication}
    public function destroy(Publication $publication)
    {
        $this->authorize('delete', $publication);

        $publication->delete();

        return response()->json(null, 204);
    }
}
