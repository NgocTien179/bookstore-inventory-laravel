<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $query = DB::table('books as b')
            ->leftJoin('categories as c', 'b.category_id', '=', 'c.category_id')
            ->leftJoin('inventory as i', 'b.book_id', '=', 'i.book_id')
            ->select('b.*', 'c.category_name', 'i.stock');

        if ($request->filled('keyword')) {
            $kw = trim((string) $request->query('keyword'));
            $query->where(function ($q) use ($kw) {
                $q->where('b.title', 'like', "%{$kw}%")
                  ->orWhere('b.author', 'like', "%{$kw}%");
            });
        }

        $books = $query->orderByDesc('b.book_id')->paginate(12)->withQueryString();

        return view('admin.books.index', compact('books'));
    }

    public function create()
    {
        $categories = DB::table('categories')->orderBy('category_name')->get();
        return view('admin.books.form', ['book' => null, 'categories' => $categories]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'nullable|string|max:255',
            'category_id' => 'required|integer',
            'price' => 'required|numeric|min:0',
            'discount' => 'nullable|numeric|min:0|max:100',
            'stock' => 'nullable|integer|min:0',
            'link_images' => 'nullable|string|max:1000',
            'description' => 'nullable|string',
        ]);

        $bookId = DB::table('books')->insertGetId([
            'title' => $request->input('title'),
            'author' => $request->input('author', ''),
            'category_id' => (int) $request->input('category_id'),
            'price' => (float) $request->input('price'),
            'discount' => (int) $request->input('discount', 0),
            'link_images' => $request->input('link_images', ''),
            'description' => $request->input('description', ''),
            'sold_quantity' => 0,
            'created_at' => now(),
        ]);

        DB::table('inventory')->insert([
            'book_id' => $bookId,
            'stock' => (int) $request->input('stock', 10),
            'reorder_level' => 5,
            'stock_status' => ((int) $request->input('stock', 10)) > 0 ? 'In Stock' : 'Out of Stock',
            'last_updated' => now(),
        ]);

        return redirect()->route('admin.books.index')->with('success', 'Đã thêm sách mới thành công!');
    }

    public function edit($id)
    {
        $book = DB::table('books as b')
            ->leftJoin('inventory as i', 'b.book_id', '=', 'i.book_id')
            ->where('b.book_id', (int) $id)
            ->select('b.*', 'i.stock')
            ->first();

        if (!$book) {
            abort(404);
        }

        $categories = DB::table('categories')->orderBy('category_name')->get();
        return view('admin.books.form', compact('book', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'nullable|string|max:255',
            'category_id' => 'required|integer',
            'price' => 'required|numeric|min:0',
            'discount' => 'nullable|numeric|min:0|max:100',
            'stock' => 'nullable|integer|min:0',
            'link_images' => 'nullable|string|max:1000',
            'description' => 'nullable|string',
        ]);

        DB::table('books')->where('book_id', (int) $id)->update([
            'title' => $request->input('title'),
            'author' => $request->input('author', ''),
            'category_id' => (int) $request->input('category_id'),
            'price' => (float) $request->input('price'),
            'discount' => (int) $request->input('discount', 0),
            'link_images' => $request->input('link_images', ''),
            'description' => $request->input('description', ''),
        ]);

        if ($request->filled('stock')) {
            $stock = (int) $request->input('stock');
            DB::table('inventory')->updateOrInsert(
                ['book_id' => (int) $id],
                [
                    'stock' => $stock,
                    'stock_status' => $stock > 0 ? 'In Stock' : 'Out of Stock',
                    'last_updated' => now(),
                ]
            );
        }

        return redirect()->route('admin.books.index')->with('success', 'Đã cập nhật thông tin sách!');
    }

    public function delete($id)
    {
        return $this->destroy($id);
    }

    public function destroy($id)
    {
        DB::table('inventory')->where('book_id', (int) $id)->delete();
        DB::table('books')->where('book_id', (int) $id)->delete();
        return redirect()->route('admin.books.index')->with('success', 'Đã xóa sách thành công!');
    }
}
