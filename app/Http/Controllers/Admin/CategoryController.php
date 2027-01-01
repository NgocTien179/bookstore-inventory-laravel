<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = DB::table('categories as c')
            ->leftJoin('books as b', 'c.category_id', '=', 'b.category_id')
            ->select('c.category_id', 'c.category_name', DB::raw('COUNT(b.book_id) as books_count'))
            ->groupBy('c.category_id', 'c.category_name')
            ->orderByDesc('c.category_id')
            ->get();

        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return redirect()->route('admin.categories.index');
    }

    public function store(Request $request)
    {
        $request->validate(['category_name' => 'required|string|max:255']);
        DB::table('categories')->insert(['category_name' => trim((string) $request->input('category_name'))]);
        return redirect()->route('admin.categories.index')->with('success', 'Đã thêm danh mục mới!');
    }

    public function edit($id)
    {
        return redirect()->route('admin.categories.index');
    }

    public function update(Request $request, $id)
    {
        $request->validate(['category_name' => 'required|string|max:255']);
        DB::table('categories')
            ->where('category_id', (int) $id)
            ->update(['category_name' => trim((string) $request->input('category_name'))]);
        return redirect()->route('admin.categories.index')->with('success', 'Đã cập nhật danh mục!');
    }

    public function delete($id)
    {
        return $this->destroy($id);
    }

    public function destroy($id)
    {
        $hasBooks = DB::table('books')->where('category_id', (int) $id)->exists();
        if ($hasBooks) {
            return back()->with('error', 'Không thể xóa danh mục đang có sách!');
        }
        DB::table('categories')->where('category_id', (int) $id)->delete();
        return redirect()->route('admin.categories.index')->with('success', 'Đã xóa danh mục!');
    }
}
