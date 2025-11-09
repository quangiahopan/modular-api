<?php

namespace Modules\Group\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Modules\Group\Http\Requests\SearchGroupRequest;
use Modules\Group\Services\GroupService;
use Modules\Group\Http\Requests\UpdateGroupRequest;
use Modules\Group\Http\Requests\CreateGroupRequest;
use Modules\Group\Transformers\GroupResource;
use Illuminate\Container\Attributes\CurrentUser;
use Modules\Auth\Models\User;
use Modules\Group\Models\Group;
use Modules\Group\Transformers\GroupResourceCollection;

class GroupController extends Controller
{
    public function __construct(
        #[CurrentUser] private User $user,
        private GroupService $groups
    ) {
    }

    public function index(SearchGroupRequest $request): JsonResponse {
        return $this->responseOk(
            new GroupResourceCollection(
                $this->groups->getPaginated(
                    $request->toObject()
                )
            )
        );
    }

    public function show(Group $group): JsonResponse {
        return $this->responseOk(
            new GroupResource($group)
        );
    }

    public function store(CreateGroupRequest $request): JsonResponse {
        return $this->responseCreated(
            new GroupResource(
                $this->groups->create(
                    $request->toObject(),
                )
            )
        );
    }

    public function update(Group $group, UpdateGroupRequest $request): JsonResponse {
        return $this->responseOk(
            new GroupResource(
                $this->groups->update(
                    $request->toObject(),
                    $group->id,
                )
            )
        );
    }

    public function destroy(Group $group): JsonResponse {
        $this->groups->delete($group->id);

        return $this->responseNoContent();
    }
}
