<?php

namespace Modules\Post\DTO;

use Carbon\Carbon;
use Modules\Post\Enums\Status;

class PostUpdateDTO
{
    public function __construct(
        public ?string $title,
        public ?string $description,
        public ?string $contents,
        public ?Status $status,
        public ?Carbon $publishedAt,
    ) {}
}
