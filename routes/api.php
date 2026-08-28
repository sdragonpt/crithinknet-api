<?php

use App\Http\Controllers\Api\Admin\UserController as AdminUserController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CommentController;
use App\Http\Controllers\Api\EventController;
use App\Http\Controllers\Api\ForumCategoryController;
use App\Http\Controllers\Api\ForumReplyController;
use App\Http\Controllers\Api\ForumTopicController;
use App\Http\Controllers\Api\PublicationController;
use App\Http\Controllers\Api\UploadController;
use Illuminate\Support\Facades\Route;

// ----- Auth -----
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
    Route::patch('/me', [AuthController::class, 'updateProfile']);
});

// ----- Publicações -----
// Leitura é pública (index/show/comentários); escrita exige login E é
// filtrada pela PublicationPolicy (só admins, via Gate::before).
Route::get('/publications', [PublicationController::class, 'index']);
Route::get('/publications/{publication}', [PublicationController::class, 'show']);
Route::get('/publications/{publication}/comments', [CommentController::class, 'indexForPublication']);
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/publications', [PublicationController::class, 'store']);
    Route::patch('/publications/{publication}', [PublicationController::class, 'update']);
    Route::delete('/publications/{publication}', [PublicationController::class, 'destroy']);

    Route::post('/publications/{publication}/comments', [CommentController::class, 'storeForPublication']);
});

// ----- Eventos -----
Route::get('/events', [EventController::class, 'index']);
Route::get('/events/{event}', [EventController::class, 'show']);
Route::get('/events/{event}/comments', [CommentController::class, 'indexForEvent']);
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/events', [EventController::class, 'store']);
    Route::patch('/events/{event}', [EventController::class, 'update']);
    Route::delete('/events/{event}', [EventController::class, 'destroy']);

    Route::post('/events/{event}/comments', [CommentController::class, 'storeForEvent']);
});

// ----- Comentários (edição/remoção "achatada", independente do pai) -----
Route::middleware('auth:sanctum')->group(function () {
    Route::patch('/comments/{comment}', [CommentController::class, 'update']);
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy']);
});

// ----- Fórum -----
// O fórum inteiro (mesmo só para ler) exige sessão iniciada E conta
// verificada por um admin (ou ser o próprio admin) — deixou de ser
// público. Ver EnsureUserCanAccessForum e User::canParticipateInForum().
Route::middleware(['auth:sanctum', 'forum.access'])->group(function () {
    Route::get('/forum-categories', [ForumCategoryController::class, 'index']);
    Route::get('/forum-categories/{forumCategory}', [ForumCategoryController::class, 'show']);
    Route::get('/forum-categories/{forumCategory}/topics', [ForumTopicController::class, 'index']);
    Route::get('/forum-topics/{forumTopic}', [ForumTopicController::class, 'show']);
});

Route::middleware('auth:sanctum')->group(function () {
    // Estrutura do fórum: só admins (PolÍtica ForumCategoryPolicy + Gate::before)
    Route::post('/forum-categories', [ForumCategoryController::class, 'store']);
    Route::delete('/forum-categories/{forumCategory}', [ForumCategoryController::class, 'destroy']);

    // Qualquer utilizador autenticado participa no fórum:
    Route::post('/forum-categories/{forumCategory}/topics', [ForumTopicController::class, 'store']);
    Route::delete('/forum-topics/{forumTopic}', [ForumTopicController::class, 'destroy']);

    Route::post('/forum-topics/{forumTopic}/replies', [ForumReplyController::class, 'store']);
    Route::patch('/forum-replies/{forumReply}', [ForumReplyController::class, 'update']);
    Route::delete('/forum-replies/{forumReply}', [ForumReplyController::class, 'destroy']);
});

// ----- Backoffice: gestão de utilizadores (só admins) -----
Route::middleware(['auth:sanctum', 'admin'])->prefix('admin')->group(function () {
    Route::get('/users', [AdminUserController::class, 'index']);
    Route::get('/users/{user}', [AdminUserController::class, 'show']);
    Route::patch('/users/{user}', [AdminUserController::class, 'update']);
    Route::delete('/users/{user}', [AdminUserController::class, 'destroy']);
});

// ----- Upload de imagens de capa (publicações/eventos) — só admins -----
Route::middleware(['auth:sanctum', 'admin'])->group(function () {
    Route::post('/uploads/image', [UploadController::class, 'image']);
});
