<?php

namespace App\Http\Controllers;

use App\Http\Requests\PostRequest;
use App\Http\Resources\PostResource;
use App\Models\Post;
use App\Services\PostService;
use Illuminate\Http\JsonResponse;

class PostController extends Controller
{
    public function __construct(private PostService $postService)
    {
    }

    public function index()
    {
        return PostResource::collection(
            $this->postService->getAll()
        );
    }

    public function store(PostRequest $request): JsonResponse
    {
        $post = $this->postService->create(
            $request->validated(),
            auth('api')->id()
        );

        return response()->json(
            new PostResource($post),
            201
        );
    }

    public function show(Post $post)
    {
        return new PostResource(
            $this->postService->getById($post)
        );
    }

   public function update(PostRequest $request, Post $post)
{
    $this->authorize('update', $post);

    $updated = $this->postService->update(
        $post,
        $request->validated()
    );

    return new PostResource($updated);
}

public function destroy(Post $post): JsonResponse
{
    $this->authorize('delete', $post);

    $this->postService->delete($post);

    return response()->json([
        'message' => 'Post deleted successfully'
    ]);
}
}