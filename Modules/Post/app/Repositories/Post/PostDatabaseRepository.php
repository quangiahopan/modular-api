<?php

namespace Modules\Post\Repositories\Post;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Modules\Post\Filters\PostFilter;
use Modules\Post\Models\Post;
use Nwidart\Modules\Facades\Module;

class PostDatabaseRepository implements PostRepository
{
    public function __construct(protected Post $model)
    {
        $this->model = $model;
    }

    public function paginate(PostFilter $filter): LengthAwarePaginator
    {
        $builder = $this->model->with(['author']);
        if (Module::isEnabled('Comment')) {
            $builder->with(['comments' => fn ($query) => $query->take(3)]);
        }
        if (Module::isEnabled('Media')) {
            $builder->with(['media']);
        }
        if ($filter->search) {
            $builder->whereLike('title', '%'.$filter->search.'%');
        }
        if ($filter->status) {
            $builder->whereStatus($filter->status->value);
        }
        if ($filter->publishedStart) {
            $builder->where('published_at', '>=', $filter->publishedStart->startOfDay());
        }
        if ($filter->publishedEnd) {
            $builder->where('published_at', '<=', $filter->publishedEnd->endOfDay());
        }
        if ($filter->authorId) {
            $builder->whereAuthorId($filter->authorId);
        }

        return $builder
            ->orderBy($filter->sortBy, $filter->sort)
            ->paginate($filter->pageSize);
    }

    public function create(array $data): Post
    {
        return $this->model->create($data);
    }

    public function findOrFail(int $postId): Post
    {
        return $this->model->findOrFail($postId);
    }
}
