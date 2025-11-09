<?php

namespace Modules\Group\Filters;

use Carbon\Carbon;
use Modules\Group\Enums\Status;

class GroupFilter
{
    public function __construct(
        public string $sort = 'desc',
        public string $sortBy = 'id',
        public int $pageSize = 15,
        public string $search = '',
        public ?Status $status = null,
        public ?Carbon $createdStart = null,
        public ?Carbon $createdEnd = null,
    ) {}
}
