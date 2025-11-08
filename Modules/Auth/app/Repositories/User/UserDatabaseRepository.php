<?php

namespace Modules\Auth\Repositories\User;

use Modules\Auth\Models\User;

class UserDatabaseRepository implements UserRepository
{
    public function __construct(protected User $model)
    {
        $this->model = $model;
    }

    public function create(array $data): User
    {
        return $this->model->create($data);
    }

    public function findById(int $id): User|null
    {
        return $this->model->find($id);
    }

    public function findByEmail(string $email): User|null
    {
        return $this->model->where('email', $email)->first();
    }
}
