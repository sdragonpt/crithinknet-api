<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Publication extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'slug',
        'excerpt',
        'body',
        'cover_path',
        'status',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // morphMany = "muitos comentários, de qualquer tipo de recurso comentável,
    // que apontem para ESTA publicação". O Event tem exatamente a mesma
    // relação lá em baixo — é a reutilização que a relação polimórfica dá.
    public function comments()
    {
        return $this->morphMany(Comment::class, 'commentable')->latest();
    }

    // Scope reutilizável: Publication::published()->get() em vez de repetir
    // ->where('status', 'published') em cada controller.
    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }
}
