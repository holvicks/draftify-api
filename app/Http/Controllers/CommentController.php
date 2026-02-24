<?php

namespace App\Http\Controllers;

use App\Http\Requests\CommentRequest;
use App\Http\Resources\CommentResource;
use App\Models\Comment;
use App\Models\Post;
use App\Services\CommentService;
use Illuminate\Http\JsonResponse;

class CommentController extends Controller
{
    public function __construct(private CommentService $commentService)
    {
    }

    public function store(CommentRequest $request, Post $post): JsonResponse
    {
        $comment = $this->commentService->create(
            $request->validated(),
            auth('api')->id(),
            $post->id
        );

        return response()->json(
            new CommentResource($comment),
            201
        );
    }

    public function index(Post $post)
    {
        return CommentResource::collection(
            $this->commentService->getByPost($post->id)
        );
    }

    public function destroy(Comment $comment): JsonResponse
    {
        $this->commentService->delete($comment);

        return response()->json([
            'message' => 'Comment deleted successfully'
        ]);
    }
}