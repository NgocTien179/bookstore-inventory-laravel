<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = DB::table('users');
        if ($request->filled('keyword')) {
            $kw = trim((string) $request->query('keyword'));
            $query->where(function ($q) use ($kw) {
                $q->where('username', 'like', "%{$kw}%")
                  ->orWhere('email', 'like', "%{$kw}%")
                  ->orWhere('fullname', 'like', "%{$kw}%");
            });
        }

        $users = $query->orderByDesc('user_id')->paginate(12)->withQueryString();
        return view('admin.users.index', compact('users'));
    }

    public function activate($id)
    {
        DB::table('users')->where('user_id', (int) $id)->update(['status' => 'Active']);
        return back()->with('success', 'Đã kích hoạt tài khoản #' . $id);
    }

    public function deactivate($id)
    {
        DB::table('users')->where('user_id', (int) $id)->update(['status' => 'Inactive']);
        return back()->with('success', 'Đã tạm khóa tài khoản #' . $id);
    }

    public function destroy($id)
    {
        DB::table('users')->where('user_id', (int) $id)->delete();
        return redirect()->route('admin.users.index')->with('success', 'Đã xóa tài khoản!');
    }
}
