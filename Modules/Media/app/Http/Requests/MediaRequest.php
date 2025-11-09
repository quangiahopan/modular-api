<?php

namespace Modules\Media\Http\Requests;

use App\Rules\UploadFile;
use Illuminate\Foundation\Http\FormRequest;
use Modules\Media\DTO\MediaDTO;

class MediaRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'file' => ['required', new UploadFile],
        ];
    }

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function toObject(): MediaDTO
    {
        return new MediaDTO(
            $this->file('file')
        );
    }
}
