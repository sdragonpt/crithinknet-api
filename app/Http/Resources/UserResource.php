<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

// Um API Resource controla exatamente que campos saem no JSON — nunca
// devolvemos o model Eloquent diretamente (isso arriscaria expor a
// password hash ou outros campos internos sem querer).
class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'role' => $this->role,
            'is_verified' => (bool) $this->is_verified,
            'bio' => $this->bio,
            'created_at' => $this->created_at,
        ];
    }
}
