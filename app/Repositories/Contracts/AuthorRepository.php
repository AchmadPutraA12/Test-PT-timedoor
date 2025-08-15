<?php

namespace App\Repositories\Contracts;

use Illuminate\Support\Collection;

interface AuthorRepository
{
    public function listAllOrdered(): Collection;
    public function topAuthorsByVotes(int $limit = 10, int $minScore = 6): Collection;
}
