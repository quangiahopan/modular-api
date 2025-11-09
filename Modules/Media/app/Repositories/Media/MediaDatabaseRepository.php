<?php

namespace Modules\Media\Repositories\Media;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Modules\Media\Filters\MediaFilter;
use Modules\Media\Models\Media;

class MediaDatabaseRepository implements MediaRepository
{
    public function __construct(protected Media $model)
    {
        $this->model = $model;
    }

    public function paginate(MediaFilter $filter): LengthAwarePaginator
    {
        $builder = $this->model->query();
        if ($filter->createdStart) {
            $builder->where('created_at', '>=', $filter->createdStart->startOfDay());
        }
        if ($filter->createdEnd) {
            $builder->where('created_at', '<=', $filter->createdEnd->endOfDay());
        }
        if ($filter->search) {
            $builder->whereLike('name', '%'.$filter->search.'%');
        }

        return $builder
            ->orderBy($filter->sortBy, $filter->sort)
            ->paginate($filter->pageSize);
    }

    public function findOrFail(int $mediaId): Media
    {
        return $this->model->findOrFail($mediaId);
    }
}
