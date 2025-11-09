<?php

namespace Modules\Media\Services;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Model;
use Modules\Media\DTO\MediaDTO;
use Modules\Media\Filters\MediaFilter;
use Modules\Media\Repositories\Media\MediaRepository;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class MediaService
{
    public function __construct(protected MediaRepository $repo)
    {
    }

    public function getPaginated(MediaFilter $filter): LengthAwarePaginator
    {
        return $this->repo->paginate($filter);
    }

    public function create(MediaDTO $dto, Model $model): Media
    {
        $collection = $dto->collection ?? 'files';
        $model->addMedia($dto->file)->toMediaCollection($collection);

        return $model->getLastMedia($collection);
    }

    public function delete(int $mediaId): void
    {
        $media = $this->repo->findOrFail($mediaId);

        $media->delete();
    }
}
