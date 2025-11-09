<?php

namespace Modules\Group\Repositories\Group;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Modules\Group\Filters\GroupFilter;
use Modules\Group\Models\Group;

class GroupDatabaseRepository implements GroupRepository
{
    public function __construct(protected Group $model)
    {
        $this->model = $model;
    }

    public function paginate(GroupFilter $filter): LengthAwarePaginator
    {
        $builder = $this->model->query();
        if ($filter->search) {
            $builder->whereLike('name', '%'.$filter->search.'%');
        }
        if ($filter->status) {
            $builder->whereStatus($filter->status->value);
        }
        if ($filter->createdStart) {
            $builder->where('created_at', '>=', $filter->createdStart->startOfDay());
        }
        if ($filter->createdEnd) {
            $builder->where('created_at', '<=', $filter->createdEnd->endOfDay());
        }

        return $builder
            ->orderBy($filter->sortBy, $filter->sort)
            ->paginate($filter->pageSize);
    }

    public function create(array $data): Group
    {
        return $this->model->create($data);
    }

    public function findOrFail(int $groupId): Group
    {
        return $this->model->findOrFail($groupId);
    }
}
