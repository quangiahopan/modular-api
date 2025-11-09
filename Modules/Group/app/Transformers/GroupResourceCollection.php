<?php

namespace Modules\Group\Transformers;

use App\Traits\HasCollectionMetadata;
use Illuminate\Http\Resources\Json\ResourceCollection;

class GroupResourceCollection extends ResourceCollection
{
    use HasCollectionMetadata;

    public $collects = GroupResource::class;
}
