<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookRequest;
use App\Http\Resources\BookItemResource;
use App\Http\Resources\BookListResource;
use App\Models\Book;
use App\Utils\ExchangeConverter;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BookController extends Controller
{
    use ExchangeConverter;

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return BookListResource::collection(Book::with(['category', 'author'])->get());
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

        return response($book->toResource(BookListResource::class), Response::HTTP_CREATED);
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

        return $book->toResource(BookItemResource::class);
    }

    public function expensiveBooks(Request $request)
    {
        return BookListResource::collection(
            Book::with(['category', 'author'])->where('price_huf', '>', function(Builder $query) {
                $query->selectRaw('avg(b.price_huf)')->from('books as b');
            })->get()
        );
    }
}
