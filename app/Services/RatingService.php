<?php

namespace App\Services;

use App\Repositories\Contracts\BookRepository;
use App\Repositories\Contracts\RatingRepository;
use Illuminate\Validation\ValidationException;

class RatingService
{
    public function __construct(
        private BookRepository $books,
        private RatingRepository $ratings,
    ) {}

    public function store(array $data): void
    {
        if (! $this->books->existsForAuthor((int)$data['book_id'], (int)$data['author_id'])) {
            throw ValidationException::withMessages([
                'book_id' => 'Book tidak sesuai dengan Author.',
            ]);
        }
        $this->ratings->create($data);
    }
}
