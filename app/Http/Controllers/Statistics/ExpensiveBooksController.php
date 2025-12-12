<?php

namespace App\Http\Controllers\Statistics;

use App\Http\Controllers\Controller;
use App\Http\Resources\BookListResource;
use App\Models\Book;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\Request;

class ExpensiveBooksController extends Controller
{
    public function __invoke()
    {
        return BookListResource::collection(
            Book::with(['category', 'author'])->where('price_huf', '>', function(Builder $query) {
                $query->selectRaw('avg(b.price_huf)')->from('books as b');
            })->get()
        );
    }
}
