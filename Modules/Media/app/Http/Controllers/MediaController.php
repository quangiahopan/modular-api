<?php

namespace Modules\Media\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Modules\Media\Services\MediaService;
use Modules\Auth\Models\User;
use Illuminate\Container\Attributes\CurrentUser;
use Modules\Media\Http\Requests\MediaRequest;
use Modules\Media\Http\Requests\SearchMediaRequest;
use Modules\Media\Models\Media;
use Modules\Media\Transformers\MediaResource;
use Modules\Post\Models\Post;

class MediaController extends Controller
{
    public function __construct(
        #[CurrentUser] private User $user,
        private MediaService $media
    ) {
    }

    public function index(SearchMediaRequest $request)
    {
        return $this->responseOk(
            MediaResource::collection(
                $this->media->getPaginated($request->toObject())
            )
        );
    }

    public function store(string $model, int $modelId, MediaRequest $request)
    {
        switch ($model) {
            case 'posts':
                $model = app(Post::class)->findOrFail($modelId);
        }

        return $this->responseCreated(
            new MediaResource(
                $this->media->create($request->toObject(), $model)
            )
        );
    }

    public function show(Media $media): JsonResponse
    {
        return $this->responseOk(new MediaResource($media));
    }

    public function destroy(Media $media): JsonResponse
    {
        $this->media->delete($media->id);

        return $this->responseNoContent();
    }
}
