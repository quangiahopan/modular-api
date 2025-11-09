<?php

namespace Modules\Tag\DTO;

class TagCreateDTO
{
    public function __construct(
        public array $name,
    ) {}
}
