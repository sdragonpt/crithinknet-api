<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\ForumCategory;
use App\Models\Publication;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Administrador CritHinkNet',
            'email' => 'admin@crithinknet.org',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'is_verified' => true,
        ]);

        // Já verificado — para dar para testar o fórum "out of the box".
        $member = User::create([
            'name' => 'Membro de Teste',
            'email' => 'membro@crithinknet.org',
            'password' => Hash::make('password'),
            'role' => 'user',
            'is_verified' => true,
        ]);

        // Por verificar — para testares o fluxo de aprovação no backoffice
        // (Utilizadores > ícone de verificação).
        User::create([
            'name' => 'Novo Membro (por verificar)',
            'email' => 'pendente@crithinknet.org',
            'password' => Hash::make('password'),
            'role' => 'user',
            'is_verified' => false,
        ]);

        $publication = Publication::create([
            'user_id' => $admin->id,
            'title' => 'Bem-vindos à nova plataforma da CritHinkNet',
            'slug' => Str::slug('Bem-vindos à nova plataforma da CritHinkNet'),
            'excerpt' => 'A rede tem agora um novo espaço digital, com backoffice e comunidade.',
            'body' => "Esta é a primeira publicação de demonstração. Substitui pelo conteúdo real vindo do site antigo.",
            'status' => 'published',
            'published_at' => now(),
        ]);

        Event::create([
            'user_id' => $admin->id,
            'title' => 'Jornadas do Pensamento Crítico 2027',
            'slug' => 'jornadas-pensamento-critico-2027',
            'description' => 'Evento anual online sobre pensamento crítico no ensino superior.',
            'starts_at' => now()->addMonths(2),
            'ends_at' => now()->addMonths(2)->addHours(3),
            'is_online' => true,
            'registration_url' => 'https://example.com/inscricao',
        ]);

        $category = ForumCategory::create([
            'name' => 'Geral',
            'slug' => 'geral',
            'description' => 'Discussões gerais sobre pensamento crítico.',
        ]);

        $topic = $category->topics()->create([
            'user_id' => $member->id,
            'title' => 'Boas-vindas ao fórum!',
            'slug' => 'boas-vindas-ao-forum',
            'last_activity_at' => now(),
        ]);

        $topic->replies()->create([
            'user_id' => $member->id,
            'body' => 'Que bom ter este espaço para discutirmos ideias!',
        ]);

        $publication->comments()->create([
            'user_id' => $member->id,
            'body' => 'Ótima iniciativa, obrigado!',
        ]);

        $this->command->info('Seed concluído. Login admin: admin@crithinknet.org / password');
    }
}
