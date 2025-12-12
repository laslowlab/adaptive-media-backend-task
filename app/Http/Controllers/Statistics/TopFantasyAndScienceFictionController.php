<?php

namespace App\Http\Controllers\Statistics;

use App\Http\Controllers\Controller;
use App\Http\Resources\BookListResource;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TopFantasyAndScienceFictionController extends Controller
{
    public function __invoke()
    {
        return BookListResource::collection(
            Book::with(['author', 'category'])
                ->whereIn('id', function ($query) {
                    $query->select('id')
                        ->from(DB::raw('(
                                SELECT books.id,
                                       ROW_NUMBER() OVER (PARTITION BY books.category_id ORDER BY books.price_huf DESC) as rn
                                FROM books
                                INNER JOIN categories ON books.category_id = categories.id
                                WHERE categories.name IN ("Fantasy", "Science Fiction (Sci-Fi)")
                            ) as ranked_books'))
                        ->where('rn', '<=', 3);
                })
                ->get()
        );
    }
}
