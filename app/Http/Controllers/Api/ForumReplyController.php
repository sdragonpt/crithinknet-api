<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreForumReplyRequest;
use App\Http\Resources\ForumReplyResource;
use App\Models\ForumReply;
use App\Models\ForumTopic;

class ForumReplyController extends Controller
{
    // POST /api/forum-topics/{forumTopic}/replies
    public function store(StoreForumReplyRequest $request, ForumTopic $forumTopic)
    {
        if (! $request->user()->canParticipateInForum()) {
            abort(403, 'A tua conta ainda não foi verificada por um administrador. Só depois de verificada podes participar no fórum.');
        }

        if ($forumTopic->is_locked && ! $request->user()->isAdmin()) {
            abort(403, 'Este tópico está fechado a novas respostas.');
        }

        $reply = $forumTopic->replies()->create([
            'user_id' => $request->user()->id,
            'body' => $request->validated('body'),
        ]);

        $forumTopic->update(['last_activity_at' => now()]);

        return new ForumReplyResource($reply->load('user'));
    }

    public function update(StoreForumReplyRequest $request, ForumReply $forumReply)
    {
        $this->authorize('update', $forumReply);

        $forumReply->update(['body' => $request->validated('body')]);

        return new ForumReplyResource($forumReply->load('user'));
    }

    public function destroy(ForumReply $forumReply)
    {
        $this->authorize('delete', $forumReply);

        $forumReply->delete();

        return response()->json(null, 204);
    }
}
