<?php

namespace Modules\Media\DTO;

use Illuminate\Http\UploadedFile;

class MediaDTO
{
    public function __construct(
        public UploadedFile $file,
    ) {}
}
