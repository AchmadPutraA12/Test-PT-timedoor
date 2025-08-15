<?php

namespace App\Repositories\Contracts;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface BookRepository
{
    public function paginateTopBooks(?string $q, int $perPage): LengthAwarePaginator;
    public function booksByAuthor(int $authorId): Collection;
    public function existsForAuthor(int $bookId, int $authorId): bool;
}
