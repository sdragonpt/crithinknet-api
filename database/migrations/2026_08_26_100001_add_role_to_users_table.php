<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Não mexemos na migration original create_users_table (essa vem do scaffold
// do Laravel) — em vez disso adicionamos o que precisamos numa migration
// separada. É a prática normal: cada alteração ao schema é o seu próprio
// ficheiro, para o histórico ficar claro e reversível.
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('user')->after('password'); // 'admin' | 'user'
            $table->text('bio')->nullable()->after('role');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'bio']);
        });
    }
};
