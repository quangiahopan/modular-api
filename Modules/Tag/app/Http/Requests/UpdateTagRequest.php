<?php

namespace Modules\Tag\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\Tag\DTO\TagUpdateDTO;

class UpdateTagRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'name' => 'string',
        ];
    }

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function toObject(): TagUpdateDTO
    {
        return new TagUpdateDTO(
            $this->string('name'),
        );
    }
}
