<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class WishlistController extends Controller
{
    public function index()
    {
        $list_fav = DB::table('wishlist as w')
            ->leftJoin('books as b', 'w.book_id', '=', 'b.book_id')
            ->leftJoin('book_sets as bs', 'w.book_id', '=', 'bs.set_id')
            ->where('w.user_id', Auth::id())
            ->select(
                'w.wishlist_id',
                'b.book_id as b_id',
                'b.title as b_title',
                'b.link_images as b_img',
                'b.price as b_price',
                'b.discount as b_disc',
                'bs.set_id as s_id',
                'bs.name as s_title',
                'bs.link_images as s_img',
                'bs.price as s_price',
                'bs.discount as s_disc'
            )
            ->orderByDesc('w.wishlist_id')
            ->get();

        return view('client.wishlist.index', compact('list_fav'));
    }

    public function toggle(Request $request)
    {
        $userId = Auth::id();
        $bookId = (int) $request->query('book_id');

        if ($bookId <= 0) {
            return back();
        }

        $exists = DB::table('wishlist')
            ->where('user_id', $userId)
            ->where('book_id', $bookId)
            ->exists();

        if ($exists) {
            DB::table('wishlist')
                ->where('user_id', $userId)
                ->where('book_id', $bookId)
                ->delete();

            return back()->with('info', 'Đã bỏ sản phẩm khỏi danh sách yêu thích.');
        }

        DB::table('wishlist')->insert([
            'user_id' => $userId,
            'book_id' => $bookId,
        ]);

        return back()->with('success', 'Đã thêm vào danh sách yêu thích!');
    }

    public function destroy($id)
    {
        DB::table('wishlist')
            ->where('wishlist_id', (int) $id)
            ->where('user_id', Auth::id())
            ->delete();

        return redirect()->route('wishlist.index')
            ->with('success', 'Đã bỏ sản phẩm ra khỏi danh sách yêu thích!');
    }
}
