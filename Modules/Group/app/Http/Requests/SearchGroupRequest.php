<?php

namespace Modules\Group\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\Group\Enums\Status;
use Illuminate\Validation\Rule;
use Modules\Group\Filters\GroupFilter;

class SearchGroupRequest extends FormRequest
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
            'created_start' => 'date',
            'created_end' => 'date',
        ];
    }

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function toObject(): GroupFilter
    {
        return new GroupFilter(
            $this->string('sort', 'desc'),
            $this->string('sort_by', 'id'),
            $this->integer('page_size', 15),
            $this->string('search'),
            $this->enum('status', Status::class),
            $this->date('created_start'),
            $this->date('created_end'),
        );
    }
}
