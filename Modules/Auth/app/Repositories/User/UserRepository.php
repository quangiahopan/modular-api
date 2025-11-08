<?php
namespace Modules\Auth\Repositories\User;

use Modules\Auth\Models\User;

interface UserRepository
{
    public function create(array $data): User;
    public function findById(int $id): User|null;
    public function findByEmail(string $email): User|null;
}
