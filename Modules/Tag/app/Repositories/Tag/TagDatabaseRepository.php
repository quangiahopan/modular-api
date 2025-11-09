<?php

namespace Modules\Tag\Repositories\Tag;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Modules\Tag\Filters\TagFilter;
use Modules\Tag\Models\Tag;
use Modules\Post\Models\Post;
use Illuminate\Database\Eloquent\Builder;

class TagDatabaseRepository implements TagRepository
{
    public function __construct(protected Tag $model)
    {
        $this->model = $model;
    }

    public function paginate(TagFilter $filter): LengthAwarePaginator
    {
        $builder = $this->model->query();
        if ($filter->search) {
            $builder->whereLike('name', '%'.$filter->search.'%');
        }
        if ($filter->createdStart) {
            $builder->where('created_at', '>=', $filter->createdStart->startOfDay());
        }
        if ($filter->createdEnd) {
            $builder->where('created_at', '<=', $filter->createdEnd->endOfDay());
        }

        return $builder
            ->orderBy($filter->sortBy, $filter->sort)
            ->paginate($filter->pageSize);
    }

    public function create(array $data): Tag
    {
        return $this->model->create($data);
    }

    public function upsert(array $data): Tag
    {
        $this->model->upsert($data, ['name']);

        return $this->model->where($data)->firstOrFail();
    }

    public function findOrFail(int $tagId): Tag
    {
        return $this->model->findOrFail($tagId);
    }
}
