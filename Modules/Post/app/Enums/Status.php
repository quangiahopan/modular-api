<?php

namespace Modules\Post\Enums;

enum Status: string
{
    case Draft = 'draft';
    case Published = 'published';
}
