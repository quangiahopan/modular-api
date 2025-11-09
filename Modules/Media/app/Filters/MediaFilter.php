<?php

namespace Modules\Media\Filters;

use Carbon\Carbon;

class MediaFilter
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
