<?php

namespace Modules\Group\DTO;

use Modules\Group\Enums\Status;

class GroupCreateDTO
{
    public function __construct(
        public string $name,
        public Status $status,
    ) {}
}
