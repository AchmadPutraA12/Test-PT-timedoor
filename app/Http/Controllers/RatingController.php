<?php

namespace App\Http\Controllers;

use App\Http\Requests\Rating\BooksByAuthorRequest;
use App\Http\Requests\Rating\StoreRequest;
use App\Models\Author;
use App\Models\Book;
use App\Models\Rating;
use Illuminate\Http\Request;
use App\Repositories\Contracts\AuthorRepository;        // <—
use App\Repositories\Contracts\BookRepository;
use App\Services\RatingService;

class RatingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(
        Request $request,
        AuthorRepository $authors,
        BookRepository $books
    ) {
        $authorId = (int) $request->query('author_id', 0);

        return view('rating.create', [
            'authors'  => $authors->listAllOrdered(),
            'books'    => $authorId ? $books->booksByAuthor($authorId) : collect(),
            'authorId' => $authorId ?: null,
        ]);
    }

    public function store(StoreRequest $request, RatingService $service)
    {
        // dd($request->all());
        $service->store($request->validated());
        return redirect()->route('books.index')->with('success', 'Rating berhasil disimpan.');
    }

    public function booksByAuthor(BooksByAuthorRequest $request, BookRepository $books)
    {
        $authorId = (int) $request->validated()['author_id'];
        return response()->json($books->booksByAuthor($authorId));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
