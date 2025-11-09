<?php

namespace Modules\Group\Models;

use Illuminate\Database\Eloquent\Model;
use Modules\Group\Enums\Status;

class Group extends Model
{
    protected $fillable = [
        'name',
        'status'
    ];

    protected $casts = [
        'status' => Status::class,
    ];
}
