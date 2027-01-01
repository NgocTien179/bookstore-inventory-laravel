<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $query = Book::leftJoin('inventory as i', 'books.book_id', '=', 'i.book_id')
            ->leftJoin('categories as c', 'books.category_id', '=', 'c.category_id')
            ->select('books.*', 'i.stock', 'c.category_name');

        $category_name = 'Trang chủ';

        if ($request->filled('category')) {
            $categoryId = (int) $request->query('category');
            $query->where('books.category_id', $categoryId);
            $cat = DB::table('categories')->where('category_id', $categoryId)->first();
            $category_name = $cat ? ('Danh mục: ' . $cat->category_name) : 'Danh mục';
        }

        if ($request->filled('keyword')) {
            $keyword = trim((string) $request->query('keyword'));
            $query->where(function ($q) use ($keyword) {
                $q->where('books.title', 'like', "%{$keyword}%")
                  ->orWhere('books.author', 'like', "%{$keyword}%");
            });
            $category_name = 'Kết quả tìm kiếm: "' . $keyword . '"';
        }

        $view = $request->query('view');
        if ($view === 'best_seller') {
            $query->orderBy('books.sold_quantity', 'desc');
            if ($category_name === 'Trang chủ') {
                $category_name = 'Sách bán chạy';
            }
        } elseif ($view === 'new') {
            $query->orderBy('books.book_id', 'desc');
            if ($category_name === 'Trang chủ') {
                $category_name = 'Sách mới nhất';
            }
        } else {
            $query->orderBy('books.book_id', 'desc');
        }

        $books = $query->paginate(12)->withQueryString();

        return view('client.home', [
            'books' => $books,
            'category_name' => $category_name,
        ]);
    }
}
