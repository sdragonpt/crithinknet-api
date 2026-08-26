<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCommentRequest;
use App\Http\Resources\CommentResource;
use App\Models\Comment;
use App\Models\Event;
use App\Models\Publication;
use Illuminate\Http\Request;

// Um único controller trata comentários para os dois tipos de recurso
// comentável (Publication e Event) graças à relação polimórfica — evita
// duplicar esta lógica toda num PublicationCommentController e
// EventCommentController separados.
class CommentController extends Controller
{
    // GET /api/publications/{publication}/comments
    public function indexForPublication(Publication $publication)
    {
        return CommentResource::collection(
            $publication->comments()->with('user')->paginate(20)
        );
    }

    // POST /api/publications/{publication}/comments
    public function storeForPublication(StoreCommentRequest $request, Publication $publication)
    {
        $comment = $publication->comments()->create([
            'user_id' => $request->user()->id,
            'body' => $request->validated('body'),
        ]);

        return new CommentResource($comment->load('user'));
    }

    // GET /api/events/{event}/comments
    public function indexForEvent(Event $event)
    {
        return CommentResource::collection(
            $event->comments()->with('user')->paginate(20)
        );
    }

    // POST /api/events/{event}/comments
    public function storeForEvent(StoreCommentRequest $request, Event $event)
    {
        $comment = $event->comments()->create([
            'user_id' => $request->user()->id,
            'body' => $request->validated('body'),
        ]);

        return new CommentResource($comment->load('user'));
    }

    // PATCH /api/comments/{comment} — rota "achatada": para editar/apagar
    // não precisamos de saber a que publicação/evento o comentário pertence,
    // só do próprio id.
    public function update(StoreCommentRequest $request, Comment $comment)
    {
        $this->authorize('update', $comment);

        $comment->update(['body' => $request->validated('body')]);

        return new CommentResource($comment->load('user'));
    }

    // DELETE /api/comments/{comment}
    public function destroy(Comment $comment)
    {
        $this->authorize('delete', $comment);

        $comment->delete();

        return response()->json(null, 204);
    }
}
