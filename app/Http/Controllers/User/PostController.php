<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\Post\PostStoreRequest;
use App\Http\Requests\Post\PostUpdateRequest;
use App\Models\Post;
use App\Services\PostService;

class PostController extends Controller
{
    public function __construct(
        private PostService $postService
    ) {}

    public function index()
    {
        $posts = auth()->user()
            ->posts()
            ->latest()
            ->paginate(8);

        return view('user.posts.index', compact('posts'));
    }

    public function create()
    {
        return view('user.posts.create');
    }

    public function store(PostStoreRequest $request)
    {
        $this->postService->create($request->validated(), auth()->user());

        return redirect()
            ->route('user.posts.index')
            ->with('success', 'Post created successfully.');
    }

    public function show(Post $post)
    {
        return view('user.posts.show', compact('post'));
    }

    public function edit(Post $post)
    {
        $this->ensureOwnedPost($post);

        return view('user.posts.edit', compact('post'));
    }

    public function update(PostUpdateRequest $request, Post $post)
    {
        $this->ensureOwnedPost($post);

        $this->postService->update($post, $request->validated());

        return redirect()
            ->route('user.posts.index')
            ->with('success', 'Post updated successfully.');
    }

    public function destroy(Post $post)
    {
        $this->ensureOwnedPost($post);

        $post->delete();

        return redirect()
            ->route('user.posts.index')
            ->with('success', 'Post deleted successfully.');
    }

    private function ensureOwnedPost(Post $post): void
    {
        abort_unless($post->user_id === auth()->id(), 403);
    }
}
