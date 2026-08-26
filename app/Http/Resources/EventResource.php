<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EventResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'description' => $this->description,
            'starts_at' => $this->starts_at,
            'ends_at' => $this->ends_at,
            'location' => $this->location,
            'is_online' => $this->is_online,
            'registration_url' => $this->registration_url,
            'cover_path' => $this->cover_path,
            'is_past' => $this->starts_at?->isPast(),
            'organizer' => new UserResource($this->whenLoaded('user')),
            'comments_count' => $this->whenCounted('comments'),
        ];
    }
}
