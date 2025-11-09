<?php

namespace Modules\Post\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Auth\Models\User;
use Modules\Comment\Traits\Models\HasComments;
use Modules\Post\Enums\Status;
use Modules\Tag\Traits\HasTags;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Post extends Model implements HasMedia
{
    use HasComments;
    use HasTags;
    use InteractsWithMedia;

    protected $fillable = [
        'title',
        'description',
        'contents',
        'published_at',
        'author_id',
        'status'
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'status' => Status::class,
    ];

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
