<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Http\Requests\StoreBookRequest;
use App\Http\Requests\UpdateBookRequest;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Book::with('category')->get();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreBookRequest $request)
    {
        $book = new Book();
        $book->book_name = $request->input('book_name');
        $book->book_author_name = $request->input('book_author_name');
        $book->book_price = $request->input('book_price');
        $book->book_stock = $request->input('book_stock');
        $book->book_status = $request->input('book_status');
        $book->save();

        return $book;
    }

    /**
     * Display the specified resource.
     */
    public function show(Book $book)
    {
        return $book->load('category');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateBookRequest $request, Book $book)
    {
        if ($book->update($request->all())) {
            return response()->json(['success' => true, 'book' => $book]);
        }
        return response()->json(['success' => false]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Book $book)
    {
        if ($book->delete()) {
            return response()->json(['success' => true]);
        }
        return response()->json(['success' => false]);
    }
}