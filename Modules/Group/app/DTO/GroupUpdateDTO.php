<?php

namespace Modules\Group\DTO;

use Modules\Group\Enums\Status;

class GroupUpdateDTO
{
    public function __construct(
        public ?string $name,
        public ?Status $status,
    ) {}
}
