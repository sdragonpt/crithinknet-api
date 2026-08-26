<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    protected $fillable = [
        'user_id',
        'body',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // morphTo = o inverso do morphMany nos models Publication/Event:
    // "a que recurso é que ESTE comentário pertence?". O Laravel resolve
    // isto sozinho a partir das colunas commentable_type/commentable_id.
    public function commentable()
    {
        return $this->morphTo();
    }
}
