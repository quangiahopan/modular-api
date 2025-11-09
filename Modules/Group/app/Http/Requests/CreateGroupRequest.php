<?php

namespace Modules\Group\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\Group\DTO\GroupCreateDTO;
use Modules\Group\Enums\Status;
use Illuminate\Validation\Rule;

class CreateGroupRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|min:3|max:50',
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

    public function toObject(): GroupCreateDTO
    {
        return new GroupCreateDTO(
            $this->string('name'),
            $this->enum('status', Status::class),
        );
    }
}
