<?php

namespace Modules\Comment\Traits\Models;

use Illuminate\Database\Eloquent\Relations\MorphMany;
use Modules\Comment\Models\Comment;

trait HasComments
{
    public function comments(): MorphMany
    {
        return $this->morphMany(Comment::class, 'commentable')->latest('id');
    }
}
