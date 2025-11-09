<?php

namespace Modules\Tag\Traits;

use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Modules\Tag\Models\Tag;

trait HasTags
{
    public function tags(): MorphToMany
    {
        return $this->morphToMany(Tag::class, 'taggable')->withTimestamps();
    }
}
