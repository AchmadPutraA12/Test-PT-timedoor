<?php

namespace App\Repositories\Eloquent;

use App\Models\Rating;
use App\Repositories\Contracts\RatingRepository;

class EloquentRatingRepository implements RatingRepository
{
    public function create(array $data): Rating
    {
        return Rating::create([
            'book_id' => $data['book_id'],
            'score'   => $data['score'],
        ]);
    }
}
