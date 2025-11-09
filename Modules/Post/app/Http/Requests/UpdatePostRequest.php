<?php

namespace Modules\Post\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\Post\DTO\PostUpdateDTO;
use Modules\Post\Enums\Status;
use Illuminate\Validation\Rule;
use Modules\Post\Models\Post;

class UpdatePostRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'title' => 'string|min:3|max:50',
            'description' => 'string',
            'contents' => 'string',
            'status' => [Rule::enum(Status::class)],
            'published_at' => 'date'
        ];
    }

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('update', Post::class);
    }

    public function toObject(): PostUpdateDTO
    {
        return new PostUpdateDTO(
            $this->string('title'),
            $this->string('description'),
            $this->string('contents'),
            $this->enum('status', Status::class),
            $this->date('published_at'),
        );
    }
}
