<?php

namespace Modules\Group\Repositories\Group;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Modules\Group\Filters\GroupFilter;
use Modules\Group\Models\Group;

interface GroupRepository
{
    public function paginate(GroupFilter $filter): LengthAwarePaginator;
    public function create(array $data): Group;
    public function findOrFail(int $groupId): Group;
}
