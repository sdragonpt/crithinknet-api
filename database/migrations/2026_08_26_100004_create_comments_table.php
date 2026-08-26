<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            // Relação polimórfica: um comentário pode pertencer a uma Publication
            // OU a um Event, sem precisarmos de duas tabelas de comentários
            // separadas (comments_publications, comments_events). O Laravel
            // guarda o tipo ("App\Models\Publication") e o id na mesma linha.
            $table->morphs('commentable'); // cria commentable_type + commentable_id (+ índice)
            $table->text('body');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('comments');
    }
};
