<?php

namespace Modules\Post\Transformers;

use App\Traits\HasCollectionMetadata;
use Illuminate\Http\Resources\Json\ResourceCollection;

class PostResourceCollection extends ResourceCollection
{
    use HasCollectionMetadata;

    public $collects = PostResource::class;
}
