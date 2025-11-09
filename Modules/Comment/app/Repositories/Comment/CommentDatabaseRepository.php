<?php

namespace Modules\Comment\Repositories\Comment;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Modules\Comment\Filters\CommentFilter;
use Modules\Comment\Models\Comment;
use Modules\Post\Models\Post;

class CommentDatabaseRepository implements CommentRepository
{
    public function __construct(protected Comment $model)
    {
        $this->model = $model;
    }

    public function paginate(CommentFilter $filter): LengthAwarePaginator
    {
        $builder = $this->model->with(['commentable']);
        if ($filter->search) {
            $builder->whereLike('body', '%'.$filter->search.'%');
        }
        if ($filter->userId) {
            $builder->whereUserId($filter->userId);
        }
        if ($filter->createdStart) {
            $builder->where('created_at', '>=', $filter->createdStart->startOfDay());
        }
        if ($filter->createdEnd) {
            $builder->where('created_at', '<=', $filter->createdEnd->endOfDay());
        }
        if ($filter->commentableId) {
            $builder->whereCommentableId($filter->commentableId);
        }

        if ($filter->commentable) {
            $commentableClass = [
                'posts' => Post::class,
            ];
            $builder->where('commentable_type', $commentableClass);
        }

        return $builder
            ->orderBy($filter->sortBy, $filter->sort)
            ->paginate($filter->pageSize);
    }

    public function create(array $data): Comment
    {
        return $this->model->create($data);
    }

    public function findOrFail(int $commentId): Comment
    {
        return $this->model->findOrFail($commentId);
    }
}
