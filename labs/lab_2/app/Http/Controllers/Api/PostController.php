<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Models\Post;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;

class PostController extends Controller
{
    use ApiResponse;

    public function index(): JsonResponse
    {
        $posts = Post::with('user:id,name,email')->latest()->get();

        return $this->successResponse($posts, 'Posts retrieved successfully');
    }

    public function show(int $id): JsonResponse
    {
        $post = Post::with('user:id,name,email')->find($id);

        if (! $post) {
            return $this->errorResponse('Post not found', 404);
        }

        return $this->successResponse($post, 'Post retrieved successfully');
    }

    public function store(StorePostRequest $request): JsonResponse
    {
        $post = Post::create([
            'title' => $request->title,
            'content' => $request->content,
            'user_id' => auth('api')->id(),
        ]);

        return $this->successResponse($post, 'Post created successfully', 201);
    }

    public function update(UpdatePostRequest $request, int $id): JsonResponse
    {
        $post = Post::find($id);

        if (! $post) {
            return $this->errorResponse('Post not found', 404);
        }

        $this->authorize('update', $post);

        $post->update($request->validated());

        return $this->successResponse($post->fresh(), 'Post updated successfully');
    }

    public function destroy(int $id): JsonResponse
    {
        $post = Post::find($id);

        if (! $post) {
            return $this->errorResponse('Post not found', 404);
        }

        $this->authorize('delete', $post);

        $post->delete();

        return $this->successResponse(null, 'Post deleted successfully');
    }
}
