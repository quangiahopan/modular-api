<?php

namespace Modules\Media\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\Media\Filters\MediaFilter;

class SearchMediaRequest extends FormRequest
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
        ];
    }

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function toObject(): MediaFilter
    {
        return new MediaFilter(
            $this->string('sort', 'desc'),
            $this->string('sort_by', 'id'),
            $this->integer('page_size', 15),
            $this->string('search'),
            $this->date('created_start'),
            $this->date('created_end'),
        );
    }
}
