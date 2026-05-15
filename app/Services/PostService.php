<?php

namespace App\Services;

use App\Models\Post;
use App\Models\User;

class PostService
{
    public function create(array $data, User $user): Post
    {
        return Post::create([
            'title' => $data['title'],
            'body' => $data['body'],
            'user_id' => $user->id,
        ]);
    }

    public function update(Post $post, array $data): Post
    {
        $post->update([
            'title' => $data['title'],
            'body' => $data['body'],
        ]);

        return $post;
    }

    public function findById(int $id): ?Post
    {
        return Post::find($id);
    }
}
