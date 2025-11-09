<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Http\UploadedFile;

class UploadFile implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! $value instanceof UploadedFile) {
            $fail('Invalid file.');
        }
        if (!str_starts_with($value->getMimeType(), 'image/')) {
            $fail('Invalid file type');
        }
        if ($value->getSize() > 10 * 1024 * 1024) {
            $fail('File size exceeded.');
        }
    }
}
