<?php

namespace Modules\Post\Filters;

use Carbon\Carbon;
use Modules\Post\Enums\Status;

class PostFilter
{
    public function __construct(
        public string $sort = 'desc',
        public string $sortBy = 'id',
        public int $pageSize = 15,
        public string $search = '',
        public ?Status $status = null,
        public ?Carbon $publishedStart = null,
        public ?Carbon $publishedEnd = null,
        public ?int $authorId = null,
    ) {}
}
