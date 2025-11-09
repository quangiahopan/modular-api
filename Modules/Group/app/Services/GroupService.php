<?php

namespace Modules\Group\Services;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Modules\Group\Filters\GroupFilter;
use Modules\Group\DTO\GroupCreateDTO;
use Modules\Group\DTO\GroupUpdateDTO;
use Modules\Group\Models\Group;
use Modules\Group\Repositories\Group\GroupRepository;

class GroupService
{
    public function __construct(protected GroupRepository $repo)
    {
    }

    public function getPaginated(GroupFilter $filter): LengthAwarePaginator
    {
        return $this->repo->paginate($filter);
    }

    public function create(GroupCreateDTO $dto): Group
    {
        return $this->repo->create([
            'name' => $dto->name,
            'status' => $dto->status,
        ]);
    }

    public function update(GroupUpdateDTO $dto, int $groupId): Group
    {
        $group = $this->repo->findOrFail($groupId);

        $group->update(array_filter([
            'name' => $dto->name,
            'status' => $dto->status,
        ]));

        return $group;
    }

    public function delete(int $groupId): void
    {
        $group = $this->repo->findOrFail($groupId);

        $group->delete();
    }
}
