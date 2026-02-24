<?php

namespace App\Services;

use App\Models\Comment;

class CommentService
{
    public function create(array $data, int $userId, int $postId): Comment
    {
        return Comment::create([
            'post_id' => $postId,
            'user_id' => $userId,
            'content' => $data['content'],
        ]);
    }

    public function getByPost(int $postId)
    {
        return Comment::where('post_id', $postId)
            ->with('user')
            ->latest()
            ->get();
    }

    public function delete(Comment $comment): void
    {
        $comment->delete();
    }
}