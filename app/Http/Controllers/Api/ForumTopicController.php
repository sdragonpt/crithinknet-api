<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreForumTopicRequest;
use App\Http\Resources\ForumTopicResource;
use App\Models\ForumCategory;
use App\Models\ForumTopic;
use Illuminate\Support\Facades\DB;

class ForumTopicController extends Controller
{
    // GET /api/forum-categories/{forumCategory}/topics
    public function index(ForumCategory $forumCategory)
    {
        $topics = $forumCategory->topics()
            ->with('user')
            ->withCount('replies')
            ->orderByDesc('is_pinned')
            ->orderByDesc('last_activity_at')
            ->paginate(20);

        return ForumTopicResource::collection($topics);
    }

    // GET /api/forum-topics/{forumTopic} — inclui todas as respostas
    public function show(ForumTopic $forumTopic)
    {
        return new ForumTopicResource(
            $forumTopic->load(['user', 'replies.user'])->loadCount('replies')
        );
    }

    // POST /api/forum-categories/{forumCategory}/topics
    // Cria o tópico E a primeira resposta (o "post inicial") numa transação,
    // para nunca ficar um tópico sem conteúdo se algo falhar a meio.
    public function store(StoreForumTopicRequest $request, ForumCategory $forumCategory)
    {
        // Só utilizadores verificados por um admin (ou o próprio admin)
        // podem abrir tópicos — ver User::canParticipateInForum().
        if (! $request->user()->canParticipateInForum()) {
            abort(403, 'A tua conta ainda não foi verificada por um administrador. Só depois de verificada podes participar no fórum.');
        }

        $topic = DB::transaction(function () use ($request, $forumCategory) {
            $topic = $forumCategory->topics()->create([
                'user_id' => $request->user()->id,
                'title' => $request->validated('title'),
                'slug' => $request->validated('slug'),
                'last_activity_at' => now(),
            ]);

            $topic->replies()->create([
                'user_id' => $request->user()->id,
                'body' => $request->validated('body'),
            ]);

            return $topic;
        });

        return new ForumTopicResource($topic->load(['user', 'replies.user']));
    }

    public function destroy(ForumTopic $forumTopic)
    {
        $this->authorize('delete', $forumTopic);

        $forumTopic->delete();

        return response()->json(null, 204);
    }
}
