<?php

namespace Modules\Comment\DTO;

class CommentUpdateDTO
{
    public function __construct(
        public ?string $body,
    ) {}
}
