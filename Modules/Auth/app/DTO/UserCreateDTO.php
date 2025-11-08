<?php

namespace Modules\Auth\DTO;

class UserCreateDTO
{
    public function __construct(
        public string $name,
        public string $email,
        public string $password,
    ) {}
}
