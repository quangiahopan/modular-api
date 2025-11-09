<?php

namespace Modules\Comment\Transformers;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CommentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'body' => $this->body,
            'commentable' => $this->commentable,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
