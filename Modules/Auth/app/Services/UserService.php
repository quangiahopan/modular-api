<?php

namespace Modules\Auth\Services;

use Modules\Auth\DTO\UserCreateDTO;
use Modules\Auth\Models\User;
use Modules\Auth\Repositories\User\UserRepository;

class UserService
{
    public function __construct(protected UserRepository $repo)
    {
    }

    public function findByEmail(string $email): User|null
    {
        return $this->repo->findByEmail($email);
    }

    public function create(UserCreateDTO $dto): User
    {
        return $this->repo->create([
            'name' => $dto->name,
            'email'=> $dto->email,
            'password' => bcrypt($dto->password),
        ]);
    }
}
