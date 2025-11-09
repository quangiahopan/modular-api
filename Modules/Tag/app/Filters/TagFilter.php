<?php

namespace Modules\Tag\Filters;

use Carbon\Carbon;

class TagFilter
{
    public function __construct(
        public string $sort = 'desc',
        public string $sortBy = 'id',
        public int $pageSize = 15,
        public string $search = '',
        public ?Carbon $createdStart = null,
        public ?Carbon $createdEnd = null,
    ) {}
}
