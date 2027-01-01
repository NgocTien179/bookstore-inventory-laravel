<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class BookSetController extends Controller
{
    public function detail($id)
    {
        $bookSet = DB::table('book_sets')->where('set_id', (int) $id)->first();
        if (!$bookSet) {
            abort(404);
        }

        $books = DB::table('book_set_items as bsi')
            ->join('books as b', 'bsi.book_id', '=', 'b.book_id')
            ->where('bsi.set_id', $bookSet->set_id)
            ->select('b.*')
            ->get();

        return view('client.books.index', compact('books'));
    }
}
