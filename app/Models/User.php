<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

// Este ficheiro substitui o app/Models/User.php que o scaffold do Laravel
// cria por omissão — adicionámos o HasApiTokens (Sanctum), o campo "role"
// e as relações com o resto do conteúdo que o utilizador cria.
class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_verified',
        'bio',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_verified' => 'boolean',
        ];
    }

    // Helper simples de autorização: usamos isto no Gate::before
    // (AppServiceProvider) para dar bypass total a administradores,
    // em vez de repetir "if role === admin" em cada Policy.
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    // Um utilizador só participa no fórum (criar tópicos/respostas) depois
    // de um admin o verificar no backoffice — admins estão sempre "prontos".
    public function canParticipateInForum(): bool
    {
        return $this->isAdmin() || $this->is_verified;
    }

    public function publications()
    {
        return $this->hasMany(Publication::class);
    }

    public function events()
    {
        return $this->hasMany(Event::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function forumTopics()
    {
        return $this->hasMany(ForumTopic::class);
    }

    public function forumReplies()
    {
        return $this->hasMany(ForumReply::class);
    }
}
