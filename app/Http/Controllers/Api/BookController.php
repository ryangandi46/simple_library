<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    // GET /api/books
    public function index()
    {
        return response()->json([
            'data' => Book::orderByDesc('id')->get()
        ]);
    }

    // POST /api/books
    public function store(Request $request)
    {
        $currentYear = (int) date('Y');
        $validated = $request->validate([
            'title'  => 'required|string|max:150',
            'author' => 'required|string|max:100',
            'year'   => 'nullable|integer|digits:4|max:' . $currentYear,
        ]);

        $book = Book::create($validated);

        return response()->json([
            'message' => 'Book created',
            'data' => $book
        ], 201);
    }

    // GET /api/books/{id}
    public function show($id)
    {
        $book = Book::find($id);
        if (!$book) {
            return response()->json(['message' => 'Not found'], 404);
        }
        return response()->json(['data' => $book]);
    }

    // PUT /api/books/{id}
    public function update(Request $request, $id)
    {
        $book = Book::find($id);
        if (!$book) {
            return response()->json(['message' => 'Not found'], 404);
        }

        $currentYear = (int) date('Y');
        $validated = $request->validate([
            'title'  => 'required|string|max:150',
            'author' => 'required|string|max:100',
            'year'   => 'nullable|integer|digits:4|max:' . $currentYear,
        ]);

        $book->update($validated);

        return response()->json([
            'message' => 'Book updated',
            'data' => $book
        ]);
    }

    // DELETE /api/books/{id}
    public function destroy($id)
    {
        $book = Book::find($id);
        if (!$book) {
            return response()->json(['message' => 'Not found'], 404);
        }
        $book->delete();

        return response()->json(['message' => 'Book deleted']);
    }
}
