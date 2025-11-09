<?php

namespace Modules\Post\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Modules\Post\Http\Requests\SearchPostRequest;
use Modules\Post\Services\PostService;
use Modules\Post\Http\Requests\UpdatePostRequest;
use Modules\Post\Http\Requests\CreatePostRequest;
use Modules\Post\Http\Requests\DeletePostRequest;
use Modules\Post\Transformers\PostResource;
use Illuminate\Container\Attributes\CurrentUser;
use Modules\Auth\Models\User;
use Modules\Post\Models\Post;
use Modules\Post\Transformers\PostResourceCollection;

class PostController extends Controller
{
    public function __construct(
        #[CurrentUser] private User $user,
        private PostService $posts
    ) {
    }

    public function index(SearchPostRequest $request): JsonResponse {
        return $this->responseOk(
            new PostResourceCollection(
                $this->posts->getPaginated(
                    $request->toObject()
                )
            )
        );
    }

    public function show(Post $post): JsonResponse {
        return $this->responseOk(
            new PostResource($post)
        );
    }

    public function store(CreatePostRequest $request): JsonResponse {
        return $this->responseCreated(
            new PostResource(
                $this->posts->create(
                    $request->toObject(),
                    $this->user->id
                )
            )
        );
    }

    public function update(Post $post, UpdatePostRequest $request): JsonResponse {
        return $this->responseOk(
            new PostResource(
                $this->posts->update(
                    $request->toObject(),
                    $post->id,
                )
            )
        );
    }

    public function destroy(DeletePostRequest $request, Post $post): JsonResponse {
        $this->posts->delete($post->id);

        return $this->responseNoContent();
    }
}
