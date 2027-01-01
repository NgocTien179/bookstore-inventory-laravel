<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InventoryController extends Controller
{
    public function index()
    {
        $items = DB::table('inventory as i')
            ->join('books as b', 'i.book_id', '=', 'b.book_id')
            ->select('i.*', 'b.title', 'b.author', 'b.link_images')
            ->orderBy('i.stock', 'asc')
            ->paginate(12);

        return view('admin.inventory.index', compact('items'));
    }

    public function update(Request $request, $id)
    {
        $request->validate(['stock' => 'required|integer|min:0']);
        $stock = (int) $request->input('stock');

        DB::table('inventory')
            ->where('inventory_id', (int) $id)
            ->update([
                'stock' => $stock,
                'stock_status' => $stock > 0 ? 'In Stock' : 'Out of Stock',
                'last_updated' => now(),
            ]);

        return redirect()->route('admin.inventory.index')->with('success', 'Đã cập nhật tồn kho!');
    }
}
