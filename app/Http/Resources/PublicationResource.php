<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PublicationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'excerpt' => $this->excerpt,
            // O corpo completo só faz sentido no "show" (uma publicação),
            // não em cada linha de uma listagem — poupa banda e é mais rápido.
            'body' => $this->when($request->routeIs('*.show'), $this->body),
            'cover_path' => $this->cover_path,
            'status' => $this->status,
            'published_at' => $this->published_at,
            'author' => new UserResource($this->whenLoaded('user')),
            'comments_count' => $this->whenCounted('comments'),
            'created_at' => $this->created_at,
        ];
    }
}
