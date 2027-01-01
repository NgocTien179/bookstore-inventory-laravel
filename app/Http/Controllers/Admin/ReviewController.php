<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class ReviewController extends Controller
{
    public function index()
    {
        $reviews = DB::table('reviews as r')
            ->leftJoin('users as u', 'r.user_id', '=', 'u.user_id')
            ->leftJoin('books as b', 'r.book_id', '=', 'b.book_id')
            ->select('r.*', 'u.fullname', 'u.username', 'b.title as book_title')
            ->orderByDesc('r.review_id')
            ->paginate(12);

        return view('admin.reviews.index', compact('reviews'));
    }

    public function delete($id)
    {
        return $this->destroy($id);
    }

    public function destroy($id)
    {
        DB::table('reviews')->where('review_id', (int) $id)->delete();
        return redirect()->route('admin.reviews.index')->with('success', 'Đã xóa đánh giá!');
    }
}
