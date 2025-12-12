<?php

namespace App\Http\Controllers\Statistics;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PopularCategoriesController extends Controller
{
    public function __invoke()
    {
        return Category::select([
            'name',
            DB::raw('(SELECT COUNT(*) FROM books WHERE categories.id = books.category_id) AS count'),
            DB::raw('(SELECT AVG(price_huf) FROM books WHERE categories.id = books.category_id) AS average_price'),
        ])->orderByDesc('count')->limit(3)->get();
    }
}
