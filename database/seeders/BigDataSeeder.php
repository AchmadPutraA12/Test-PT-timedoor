<?php

namespace Database\Seeders;

use App\Models\Author;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BigDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::disableQueryLog();

        Author::factory()->count(1000)->create();
        Category::factory()->count(3000)->create();

        $bookTarget = 100_000;
        $chunk      = 10_000;

        $authorIds   = Author::pluck('id')->all();
        $categoryIds = Category::pluck('id')->all();
        $now = now();

        for ($i = 0; $i < $bookTarget; $i += $chunk) {
            $take = min($chunk, $bookTarget - $i);
            $payload = [];
            for ($j = 0; $j < $take; $j++) {
                $payload[] = [
                    'author_id'   => $authorIds[array_rand($authorIds)],
                    'category_id' => $categoryIds[array_rand($categoryIds)],
                    'title'       => 'Book ' . ($i + $j + 1) . ' ' . Str::title(fake()->words(2, true)),
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ];
            }
            DB::table('books')->insert($payload);
        }

        $ratingTarget = 500_000;
        $rchunk = 10_000;

        $bookIds = Book::pluck('id')->all();
        for ($i = 0; $i < $ratingTarget; $i += $rchunk) {
            $take = min($rchunk, $ratingTarget - $i);
            $payload = [];
            for ($j = 0; $j < $take; $j++) {
                $payload[] = [
                    'book_id'    => $bookIds[array_rand($bookIds)],
                    'score'      => random_int(1, 10),
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
            DB::table('ratings')->insert($payload);
        }
    }
}
