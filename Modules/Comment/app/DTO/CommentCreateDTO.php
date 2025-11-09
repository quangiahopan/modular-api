<?php

namespace Modules\Comment\DTO;

class CommentCreateDTO
{
    public function __construct(
        public string $body,
    ) {}
}
