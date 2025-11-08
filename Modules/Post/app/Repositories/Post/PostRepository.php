<?php

namespace Modules\Post\Repositories\Post;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Modules\Post\Models\Post;

interface PostRepository
{
    public function paginate(mixed $params): LengthAwarePaginator;
    public function create(array $data): Post;
    public function findOrFail(int $postId): Post;
}
