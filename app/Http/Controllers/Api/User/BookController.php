<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use App\Http\Resources\User\BookResource;
use App\Models\Book;
use App\QueryFilters\BookFilter;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(BookFilter $filters)
    {
        $books = $filters->apply()
            ->with(['author', 'category', 'images'])
            ->where('stock_quantity', '>', 0)
            ->paginate(10);

        return BookResource::collection($books);
    }

    public function show(Book $book): BookResource
    {
        $book->load(['author', 'category', 'images']);

        return new BookResource($book);
    }
}