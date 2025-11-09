<?php

namespace Modules\Tag\Repositories\Tag;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Modules\Tag\Filters\TagFilter;
use Modules\Tag\Models\Tag;

interface TagRepository
{
    public function paginate(TagFilter $filter): LengthAwarePaginator;
    public function create(array $data): Tag;
    public function upsert(array $data): Tag;
    public function findOrFail(int $tagId): Tag;
}
