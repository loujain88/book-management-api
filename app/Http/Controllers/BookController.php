<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookRequest;
use App\Http\Requests\UpdateBookRequest;
use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index()
    {
        $book = Book::query()->get();
        return $book;
    }

    public function show(Book $book)
    {
        // $book = Book::query()->find($book);

        return $book;
    }

    public function store(StoreBookRequest $request)
    {
        $book = Book::query()->create($request->validated());

        return $book;
    }

    public function update(Book $book, UpdateBookRequest $request)
    {
        $book->update($request->validated());

        return $book;
    }
    public function destroy(Book $book)
    {

        $book->delete();
        return [
            'message' => 'Book deleted successfully'
        ];
    }
}
