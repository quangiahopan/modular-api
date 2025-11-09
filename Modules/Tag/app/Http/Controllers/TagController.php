<?php

namespace Modules\Tag\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Modules\Tag\Http\Requests\SearchTagRequest;
use Modules\Tag\Services\TagService;
use Modules\Tag\Http\Requests\UpdateTagRequest;
use Modules\Tag\Http\Requests\CreateTagRequest;
use Modules\Tag\Transformers\TagResource;
use Illuminate\Container\Attributes\CurrentUser;
use Modules\Auth\Models\User;
use Modules\Tag\Models\Tag;
use Modules\Post\Models\Post;

class TagController extends Controller
{
    public function __construct(
        #[CurrentUser] private User $user,
        private TagService $tags
    ) {
    }

    public function index(SearchTagRequest $request): JsonResponse {
        return $this->responseOk(
            TagResource::collection(
                $this->tags->getPaginated(
                    $request->toObject()
                )
            )
        );
    }

    public function show(Tag $tag): JsonResponse {
        return $this->responseOk(
            new TagResource($tag)
        );
    }

    public function store(string $tagable, int $tagableId, CreateTagRequest $request): JsonResponse {
        switch ($tagable) {
            case 'posts':
                $model = app(Post::class)->findOrFail($tagableId);
        }

        return $this->responseCreated(
            TagResource::collection(
                $this->tags->create(
                    $request->toObject(),
                    $model
                )
            )
        );
    }

    public function update(Tag $tag, UpdateTagRequest $request): JsonResponse {
        return $this->responseOk(
            new TagResource(
                $this->tags->update(
                    $request->toObject(),
                    $tag->id,
                )
            )
        );
    }

    public function destroy(Tag $tag): JsonResponse {
        $tag->posts()->detach();
        $this->tags->delete($tag->id);

        return $this->responseNoContent();
    }
}
