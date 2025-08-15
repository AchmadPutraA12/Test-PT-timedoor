<?php

namespace App\Repositories\Eloquent;

use App\Models\Book;
use App\Repositories\Contracts\BookRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class EloquentBookRepository implements BookRepository
{
    public function paginateTopBooks(?string $q, int $perPage): LengthAwarePaginator
    {
        return Book::query()
            ->with(['author:id,name', 'category:id,name'])
            ->leftJoin('ratings', 'ratings.book_id', '=', 'books.id')
            ->leftJoin('authors', 'authors.id', '=', 'books.author_id')
            ->when($q, fn($qq) => $qq->where(fn($w) => $w
                ->where('books.title', 'like', "%{$q}%")
                ->orWhere('authors.name', 'like', "%{$q}%")))
            ->groupBy('books.id')
            ->select('books.*')
            ->selectRaw('COALESCE(AVG(ratings.score),0) as avg_rating')
            ->selectRaw('COUNT(ratings.id) as votes')
            ->orderByDesc('avg_rating')->orderByDesc('votes')
            ->paginate($perPage)->appends(['q' => $q, 'per_page' => $perPage]);
    }
    public function booksByAuthor(int $authorId): Collection
    {
        return Book::where('author_id', $authorId)->orderBy('title')->get(['id', 'title']);
    }
    public function existsForAuthor(int $bookId, int $authorId): bool
    {
        return Book::where('id', $bookId)->where('author_id', $authorId)->exists();
    }
}
