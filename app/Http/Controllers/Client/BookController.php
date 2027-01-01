<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Book;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BookController extends Controller
{
    // =========================
    // 1. LIST / CATEGORY
    // =========================
    public function index(Request $request)
    {
        $query = Book::leftJoin('inventory as i', 'books.book_id', '=', 'i.book_id')
            ->select('books.*', 'i.stock');

        if ($request->category_id) {
            $query->where('books.category_id', $request->category_id);
        }

        $books = $query->orderBy('books.book_id', 'desc')
                       ->paginate(12)
                       ->withQueryString();

        return view('client.books.index', compact('books'));
    }

    // =========================
    // 2. DETAIL BOOK
    // =========================
    public function show($id)
    {
        $book = DB::table('books as b')
            ->leftJoin('categories as c', 'b.category_id', '=', 'c.category_id')
            ->leftJoin('inventory as i', 'b.book_id', '=', 'i.book_id')
            ->where('b.book_id', (int) $id)
            ->select('b.*', 'c.category_name', 'i.stock')
            ->first();

        if (!$book) {
            abort(404);
        }

        // tăng lượt xem (KHÔNG bắt login)
        DB::table('book_views')->insert([
            'user_id' => auth()->id() ?? null,
            'book_id' => $book->book_id,
            'viewed_at' => now()
        ]);

        // rating
        $rating = DB::table('reviews')
            ->where('book_id', $book->book_id)
            ->selectRaw('AVG(rating) as avg_rating, COUNT(*) as total_reviews')
            ->first();

        // reviews list
        $reviews = DB::table('reviews as r')
            ->join('users as u', 'r.user_id', '=', 'u.user_id')
            ->where('r.book_id', $book->book_id)
            ->select('r.*', 'u.fullname', 'u.username')
            ->orderBy('r.created_at', 'desc')
            ->get();

        // check wishlist
        $isWishlisted = Auth::check()
            ? DB::table('wishlist')
                ->where('user_id', Auth::id())
                ->where('book_id', $book->book_id)
                ->exists()
            : false;

        // sách liên quan cùng danh mục
        $relatedBooks = DB::table('books as b')
            ->leftJoin('inventory as i', 'b.book_id', '=', 'i.book_id')
            ->where('b.category_id', $book->category_id)
            ->where('b.book_id', '!=', $book->book_id)
            ->select('b.*', 'i.stock')
            ->orderByDesc('b.sold_quantity')
            ->limit(4)
            ->get();

        return view('client.books.detail', [
            'book' => $book,
            'avg_rating' => round($rating->avg_rating ?? 0, 1),
            'total_reviews' => $rating->total_reviews ?? 0,
            'reviews' => $reviews,
            'isWishlisted' => $isWishlisted,
            'relatedBooks' => $relatedBooks,
        ]);
    }

    // =========================
    // 3. STORE REVIEW
    // =========================
    public function storeReview(Request $request, $id)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|max:1000',
        ]);

        $book = DB::table('books')->where('book_id', (int) $id)->first();
        if (!$book) {
            abort(404);
        }

        DB::table('reviews')->insert([
            'user_id' => Auth::id(),
            'book_id' => $book->book_id,
            'rating' => (int) $request->input('rating'),
            'comment' => trim((string) $request->input('comment')),
            'created_at' => now(),
        ]);

        return redirect()->route('books.show', $book->book_id)
            ->with('success', 'Cảm ơn bạn đã gửi đánh giá cho cuốn sách này!');
    }
}
