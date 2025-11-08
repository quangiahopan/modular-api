<?php

namespace Modules\Post\Repositories\Post;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Modules\Post\Models\Post;

class PostDatabaseRepository implements PostRepository
{
    public function __construct(protected Post $model)
    {
        $this->model = $model;
    }

    public function paginate(mixed $params): LengthAwarePaginator
    {
        return $this->model->latest('id')->paginate();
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
