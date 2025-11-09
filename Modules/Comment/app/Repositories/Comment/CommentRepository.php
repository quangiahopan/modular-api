<?php

namespace Modules\Comment\Repositories\Comment;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Modules\Comment\Filters\CommentFilter;
use Modules\Comment\Models\Comment;

interface CommentRepository
{
    public function paginate(CommentFilter $filter): LengthAwarePaginator;
    public function create(array $data): Comment;
    public function findOrFail(int $commentId): Comment;
}
