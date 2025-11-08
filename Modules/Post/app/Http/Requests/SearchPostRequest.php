<?php

namespace Modules\Post\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\Post\Enums\Status;
use Illuminate\Validation\Rule;
use Modules\Post\Filters\PostFilter;

class SearchPostRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'sort' => 'string|in:desc,asc',
            'sort_by' => 'string|in:id',
            'page_size' => 'integer|max:999',
            'search' => 'string',
            'status' => [Rule::enum(Status::class)],
            'published_start' => 'date',
            'published_end' => 'date',
            'author_id' => 'integer',
        ];
    }

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function toObject(): PostFilter
    {
        return new PostFilter(
            $this->string('sort', 'desc'),
            $this->string('sort_by', 'id'),
            $this->integer('page_size', 15),
            $this->string('search'),
            $this->enum('status', Status::class),
            $this->date('published_start'),
            $this->date('published_end'),
            $this->integer('author_id'),
        );
    }
}
