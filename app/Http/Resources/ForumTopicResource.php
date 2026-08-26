<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ForumTopicResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'is_pinned' => $this->is_pinned,
            'is_locked' => $this->is_locked,
            'author' => new UserResource($this->whenLoaded('user')),
            'replies_count' => $this->whenCounted('replies'),
            'last_activity_at' => $this->last_activity_at,
            // As respostas só saem quando o tópico foi carregado com elas
            // (ver "show" no controller) — na listagem seria demasiada informação.
            'replies' => ForumReplyResource::collection($this->whenLoaded('replies')),
        ];
    }
}
