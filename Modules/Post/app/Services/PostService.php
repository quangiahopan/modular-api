<?php

namespace Modules\Post\Services;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Modules\Post\DTO\PostCreateDTO;
use Modules\Post\DTO\PostUpdateDTO;
use Modules\Post\Models\Post;
use Modules\Post\Repositories\Post\PostRepository;

class PostService
{
    public function __construct(protected PostRepository $repo)
    {
    }

    public function getPaginated(mixed $params): LengthAwarePaginator
    {
        return $this->repo->paginate($params);
    }

    public function create(PostCreateDTO $dto, int $authorId): Post
    {
        return $this->repo->create([
            'title' => $dto->title,
            'author_id'=> $authorId,
            'description'=> $dto->description,
            'contents' => $dto->contents,
            'status' => $dto->status,
            'published_at' => $dto->publishedAt,
        ]);
    }

    public function update(PostUpdateDTO $dto, int $postId): Post
    {
        $post = $this->repo->findOrFail($postId);

        $post->update(array_filter([
            'title' => $dto->title,
            'description'=> $dto->description,
            'contents' => $dto->contents,
            'status' => $dto->status,
            'published_at' => $dto->publishedAt,
        ]));

        return $post;
    }

    public function delete(int $postId): void
    {
        $post = $this->repo->findOrFail($postId);

        $post->delete();
    }
}
