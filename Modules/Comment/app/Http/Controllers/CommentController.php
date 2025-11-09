<?php

namespace Modules\Comment\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Modules\Comment\Http\Requests\SearchCommentRequest;
use Modules\Comment\Services\CommentService;
use Modules\Comment\Http\Requests\UpdateCommentRequest;
use Modules\Comment\Http\Requests\CreateCommentRequest;
use Modules\Comment\Transformers\CommentResource;
use Illuminate\Container\Attributes\CurrentUser;
use Modules\Auth\Models\User;
use Modules\Comment\Models\Comment;
use Modules\Post\Models\Post;

class CommentController extends Controller
{
    public function __construct(
        #[CurrentUser] private User $user,
        private CommentService $comments
    ) {
    }

    public function index(SearchCommentRequest $request): JsonResponse {
        return $this->responseOk(
            CommentResource::collection(
                $this->comments->getPaginated(
                    $request->toObject()
                )
            )
        );
    }

    public function commentables(string $commentable, int $commentableId, SearchCommentRequest $request): JsonResponse {
        return $this->responseOk(
            CommentResource::collection(
                $this->comments->getPaginated(
                    $request->toObject()
                )
            )
        );
    }

    public function show(Comment $comment): JsonResponse {
        return $this->responseOk(
            new CommentResource($comment)
        );
    }

    public function store(string $commentable, int $commentableId, CreateCommentRequest $request): JsonResponse {
        switch ($commentable) {
            case 'posts':
                $model = app(Post::class)->findOrFail($commentableId);
        }

        return $this->responseCreated(
            new CommentResource(
                $this->comments->create(
                    $request->toObject(),
                    $this->user->id,
                    $model
                )
            )
        );
    }

    public function update(Comment $comment, UpdateCommentRequest $request): JsonResponse {
        return $this->responseOk(
            new CommentResource(
                $this->comments->update(
                    $request->toObject(),
                    $comment->id,
                )
            )
        );
    }

    public function destroy(Comment $comment): JsonResponse {
        $this->comments->delete($comment->id);

        return $this->responseNoContent();
    }
}
