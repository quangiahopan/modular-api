<?php

namespace Modules\Group\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\Group\DTO\GroupUpdateDTO;
use Modules\Group\Enums\Status;
use Illuminate\Validation\Rule;

class UpdateGroupRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'name' => 'string|min:3|max:50',
            'status' => [Rule::enum(Status::class)],
        ];
    }

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function toObject(): GroupUpdateDTO
    {
        return new GroupUpdateDTO(
            $this->string('name'),
            $this->enum('status', Status::class),
        );
    }
}
