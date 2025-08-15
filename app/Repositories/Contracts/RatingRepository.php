<?php

namespace App\Repositories\Contracts;

use App\Models\Rating;

interface RatingRepository
{
    public function create(array $data): Rating;
}
