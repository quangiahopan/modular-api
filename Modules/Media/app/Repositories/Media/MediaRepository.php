<?php

namespace Modules\Media\Repositories\Media;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Modules\Media\Filters\MediaFilter;
use Modules\Media\Models\Media;

interface MediaRepository
{
    public function paginate(MediaFilter $filter): LengthAwarePaginator;
    public function findOrFail(int $mediaId): Media;
}
