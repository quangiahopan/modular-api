<?php

namespace Modules\Auth\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;
use Modules\Auth\DTO\UserCreateDTO;

class RegisterRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'email' => 'required|email|unique:users,email',
            'name' => 'required|string|min:3|max:50',
            'password' => [
                'required', 'string',
                Password::min(8)->mixedCase()->symbols()
            ],
        ];
    }

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function toObject(): UserCreateDTO
    {
        return new UserCreateDTO(
            $this->name,
            $this->email,
            $this->password
        );
    }
}
