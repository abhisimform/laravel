<?php

namespace App\Http\Controllers\Api;

use App\Models\Post;
use App\Http\Controllers\Controller;
use App\Http\Requests\Post\PostStoreRequest;
use App\Http\Requests\Post\PostUpdateRequest;
use App\Services\PostService;
use Illuminate\Http\JsonResponse;

class PostApiController extends Controller
{
    public function __construct(
        private PostService $postService
    ) {}

    public function index(): JsonResponse
    {
        $posts = Post::with('user')->latest()->get();

        return response()->json([
            'success' => true,
            'data' => $posts
        ], 200);
    }

    public function store(PostStoreRequest $request): JsonResponse
    {

        $post = $this->postService->create($request->validated(), auth()->user());

        return response()->json([
            'success' => true,
            'message' => 'Post created successfully',
            'data' => $post
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        $post = $this->postService->findById($id);

        if (!$post) {
            return response()->json([
                'success' => false,
                'message' => 'Post records do not exist.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $post
        ], 200);
    }

    //                                                 This called "implicit Route Model Binding"
    public function update(PostUpdateRequest $request, Post $post): JsonResponse
    {
        $updatedPost = $this->postService->update($post, $request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Post updated successfully',
            'data' => $updatedPost
        ], 200);
    }

    public function destroy(Post $post): JsonResponse
    {
        $post->delete();

        return response()->json([
            'success' => true,
            'message' => 'Post deleted successfully'
        ], 200);
    }
}
