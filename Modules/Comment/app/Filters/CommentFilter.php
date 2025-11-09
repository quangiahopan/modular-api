<?php

namespace Modules\Comment\Filters;

use Carbon\Carbon;

class CommentFilter
{
    public function __construct(
        public string $sort = 'desc',
        public string $sortBy = 'id',
        public int $pageSize = 15,
        public string $search = '',
        public ?string $commentable = '',
        public ?int $commentableId = null,
        public ?Carbon $createdStart = null,
        public ?Carbon $createdEnd = null,
        public ?int $userId = null,
    ) {}
}
