<?php

namespace App\Providers;

use App\Repositories\Contracts\AuthorRepository;
use App\Repositories\Contracts\BookRepository;
use App\Repositories\Contracts\RatingRepository;
use App\Repositories\Eloquent\EloquentAuthorRepository;
use App\Repositories\Eloquent\EloquentBookRepository;
use App\Repositories\Eloquent\EloquentRatingRepository;
use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(AuthorRepository::class, EloquentAuthorRepository::class);
        $this->app->bind(BookRepository::class,   EloquentBookRepository::class);
        $this->app->bind(RatingRepository::class, EloquentRatingRepository::class);
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
