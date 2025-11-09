<?php

namespace Modules\Tag\DTO;

class TagUpdateDTO
{
    public function __construct(
        public string $name,
    ) {}
}
