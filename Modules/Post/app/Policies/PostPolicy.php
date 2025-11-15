<?php

namespace Modules\Post\Policies;

use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Auth\Access\Response;
use Modules\Auth\Enums\RolesEnum;
use Modules\Auth\Models\User;
use Modules\Post\Models\Post;

class PostPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole([
            RolesEnum::MARKETING,
            RolesEnum::SEO,
        ]);
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole([
            RolesEnum::MARKETING,
            RolesEnum::SEO,
        ]);
    }

    public function update(User $user, Post $post): Response
    {
        return $user->id === $post->author_id
            ? Response::allow()
            : Response::denyWithStatus(404);
    }

    public function delete(User $user, Post $post): Response
    {
        return $user->id === $post->author_id
            ? Response::allow()
            : Response::denyWithStatus(404);
    }
}
