<?php

namespace App\Services;

use App\Models\Post;
use Illuminate\Support\Str;

class PostService
{
    public function create(array $data, int $userId): Post
    {
        return Post::create([
            'user_id' => $userId,
            'title' => $data['title'],
            'slug' => Str::slug($data['title']) . '-' . uniqid(),
            'content' => $data['content'],
            'published_at' => $data['published_at'] ?? null,
        ]);
    }

    public function getAll()
    {
        return Post::with('user')->latest()->get();
    }

    public function getById(Post $post): Post
    {
        return $post->load('user');
    }

    public function update(Post $post, array $data): Post
    {
        $post->update([
            'title' => $data['title'],
            'content' => $data['content'],
            'published_at' => $data['published_at'] ?? null,
        ]);

        return $post;
    }

    public function delete(Post $post): void
    {
        $post->delete();
    }
}