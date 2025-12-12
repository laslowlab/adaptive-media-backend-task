<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookRequest;
use App\Http\Resources\BookResource;
use App\Models\Book;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return BookResource::collection(Book::with(['category', 'author'])->get());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreBookRequest $request)
    {
        $book = Book::create(
            $request->validated()
        );

        if (! $book) {
            return [
                'message' => 'Book not created',
                'status' => Response::HTTP_BAD_REQUEST
            ];
        }

        return response($book->toResource(BookResource::class), Response::HTTP_CREATED);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request)
    {
        $book = Book::find($request->id);

        if (! $book) {
            return response()->json([
                'message' => 'Book not found',
                'status' => 404
            ], 404);
        }

        return $book->toResource(BookResource::class);
    }
}
