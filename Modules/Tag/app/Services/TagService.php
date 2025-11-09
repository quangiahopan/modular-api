<?php

namespace Modules\Tag\Services;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Modules\Tag\DTO\TagCreateDTO;
use Modules\Tag\DTO\TagUpdateDTO;
use Modules\Tag\Filters\TagFilter;
use Modules\Tag\Models\Tag;
use Modules\Tag\Repositories\Tag\TagRepository;

class TagService
{
    public function __construct(protected TagRepository $repo)
    {
    }

    public function getPaginated(TagFilter $filter): LengthAwarePaginator
    {
        return $this->repo->paginate($filter);
    }

    public function create(TagCreateDTO $dto, Model $model): Collection
    {
        $tags = collect($dto->name)
            ->map(fn (string $tag) => $this->repo->upsert(['name' => $tag]));

        $model->tags()->sync($tags);

        return $tags;
    }

    public function update(TagUpdateDTO $dto, int $tagId): Tag
    {
        $tag = $this->repo->findOrFail($tagId);

        $tag->update(array_filter([
            'name' => $dto->name,
        ]));

        return $tag;
    }

    public function delete(int $tagId): void
    {
        $tag = $this->repo->findOrFail($tagId);

        $tag->delete();
    }
}
