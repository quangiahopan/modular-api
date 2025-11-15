<?php

namespace Modules\Post\Transformers;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Auth\Transformers\UserResource;
use Nwidart\Modules\Facades\Module;

class PostResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        $attributes = [
            'id' => $this->id,
            'title'=> $this->title,
            'description'=> $this->description,
            'contents'=> $this->contents,
            'author'=> $this->whenLoaded('author', new UserResource($this->author)),
            'published_at'=> $this->published_at,
            'status'=> $this->status,
        ];

        if (Module::isEnabled('Comment')) {
            $attributes['comments'] = $this->whenLoaded(
                'comments',
                CommentResource::collection($this->comments)
            );
        }
        if (Module::isEnabled('Media')) {
            $attributes['media'] = $this->whenLoaded(
                'media',
                MediaResource::collection($this->media)
            );
        }

        return $attributes;
    }
}
