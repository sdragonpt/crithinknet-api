<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ForumCategoryResource;
use App\Models\ForumCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ForumCategoryController extends Controller
{
    // GET /api/forum-categories
    public function index()
    {
        return ForumCategoryResource::collection(
            ForumCategory::withCount('topics')->orderBy('name')->get()
        );
    }

    public function show(ForumCategory $forumCategory)
    {
        return new ForumCategoryResource($forumCategory->loadCount('topics'));
    }

    // POST /api/forum-categories — só admins gerem a estrutura do fórum
    public function store(Request $request)
    {
        $this->authorize('create', ForumCategory::class);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $category = ForumCategory::create([
            ...$data,
            'slug' => Str::slug($data['name']),
        ]);

        return new ForumCategoryResource($category);
    }

    public function destroy(ForumCategory $forumCategory)
    {
        $this->authorize('delete', $forumCategory);

        $forumCategory->delete();

        return response()->json(null, 204);
    }
}
