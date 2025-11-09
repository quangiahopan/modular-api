<?php

namespace Modules\Comment\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\Comment\Filters\CommentFilter;

class SearchCommentRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'sort' => 'string|in:desc,asc',
            'sort_by' => 'string|in:id',
            'user_id' => 'integer',
            'commentable_id' => 'integer',
            'commentable' => 'string',
            'page_size' => 'integer|max:999',
            'search' => 'string',
        ];
    }

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function toObject(): CommentFilter
    {
        return new CommentFilter(
            $this->string('sort', 'desc'),
            $this->string('sort_by', 'id'),
            $this->integer('page_size', 15),
            $this->string('search'),
            $this->string('commentable'),
            $this->integer('commentable_id'),
            $this->date('created_start'),
            $this->date('created_end'),
            $this->integer('user_id'),
        );
    }
}
