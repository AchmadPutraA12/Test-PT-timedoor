<?php

namespace App\Repositories\Eloquent;

use App\Models\Author;
use App\Repositories\Contracts\AuthorRepository;
use Illuminate\Support\Collection;

class EloquentAuthorRepository implements AuthorRepository
{
    public function listAllOrdered(): Collection
    {
        return Author::orderBy('name')->get(['id', 'name']);
    }

    public function topAuthorsByVotes(int $limit = 10, int $minScore = 6): Collection
    {
        // "greater than 5" => default $minScore = 6
        return Author::query()
            ->join('books', 'books.author_id', '=', 'authors.id')
            ->join('ratings', 'ratings.book_id', '=', 'books.id')
            ->where('ratings.score', '>=', $minScore)
            ->groupBy('authors.id', 'authors.name')
            ->select('authors.id', 'authors.name')
            ->selectRaw('COUNT(ratings.id) as voters')
            ->orderByDesc('voters')
            ->limit($limit)
            ->get();
    }
}
