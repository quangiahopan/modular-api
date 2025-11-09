<?php

namespace Modules\Comment\Services;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Model;
use Modules\Comment\DTO\CommentCreateDTO;
use Modules\Comment\DTO\CommentUpdateDTO;
use Modules\Comment\Filters\CommentFilter;
use Modules\Comment\Models\Comment;
use Modules\Comment\Repositories\Comment\CommentRepository;

class CommentService
{
    public function __construct(protected CommentRepository $repo)
    {
    }

    public function getPaginated(CommentFilter $filter): LengthAwarePaginator
    {
        return $this->repo->paginate($filter);
    }

    public function create(CommentCreateDTO $dto, int $userId, Model $model): Comment
    {
        return $model->comments()->create([
            'body' => $dto->body,
            'user_id' => $userId,
        ]);
    }

    public function update(CommentUpdateDTO $dto, int $commentId): Comment
    {
        $comment = $this->repo->findOrFail($commentId);

        $comment->update(array_filter([
            'body' => $dto->body,
        ]));

        return $comment;
    }

    public function delete(int $commentId): void
    {
        $comment = $this->repo->findOrFail($commentId);

        $comment->delete();
    }
}
