<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Address;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AddressController extends Controller
{
    public function create()
    {
        return view('client.address.address');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'fullname' => 'required|string|max:120',
            'phone' => 'required|string|max:20',
            'city' => 'required|string|max:120',
            'ward' => 'required|string|max:120',
            'street' => 'required|string|max:255',
        ]);

        $userId = Auth::id();
        $isDefault = $request->has('is_default') ? 1 : 0;

        DB::transaction(function () use ($userId, $validated, $isDefault) {
            if ($isDefault === 1) {
                Address::where('user_id', $userId)->update(['is_default' => 0]);
            }

            Address::create([
                'user_id' => $userId,
                'fullname' => $validated['fullname'],
                'phone' => $validated['phone'],
                'city' => $validated['city'],
                'district' => '',
                'ward' => $validated['ward'],
                'street' => $validated['street'],
                'is_default' => $isDefault,
                'created_at' => now(),
            ]);
        });

        return redirect()->route('checkout.index')->with('success', 'Thêm địa chỉ mới thành công!');
    }

    public function edit($id)
    {
        $address = Address::where('address_id', (int) $id)
            ->where('user_id', Auth::id())
            ->first();

        if (!$address) {
            return redirect()->route('checkout.index');
        }

        return view('client.address.address', compact('address'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'fullname' => 'required|string|max:120',
            'phone' => 'required|string|max:20',
            'city' => 'required|string|max:120',
            'ward' => 'required|string|max:120',
            'street' => 'required|string|max:255',
        ]);

        $address = Address::where('address_id', (int) $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $address->update([
            'fullname' => $validated['fullname'],
            'phone' => $validated['phone'],
            'city' => $validated['city'],
            'district' => '',
            'ward' => $validated['ward'],
            'street' => $validated['street'],
        ]);

        return redirect()->route('checkout.index')->with('success', 'Cập nhật địa chỉ thành công!');
    }

    public function destroy($id)
    {
        $address = Address::where('address_id', (int) $id)
            ->where('user_id', Auth::id())
            ->first();

        if (!$address) {
            return redirect()->route('checkout.index');
        }

        if ((int) $address->is_default === 1) {
            return back()->with('error', 'Không thể xóa địa chỉ mặc định!');
        }

        $address->delete();

        return redirect()->route('checkout.index')->with('success', 'Đã xóa địa chỉ!');
    }

    public function setDefault($id)
    {
        $userId = Auth::id();

        DB::transaction(function () use ($userId, $id) {
            Address::where('user_id', $userId)->update(['is_default' => 0]);
            Address::where('address_id', (int) $id)
                ->where('user_id', $userId)
                ->update(['is_default' => 1]);
        });

        return redirect()->route('checkout.index')->with('success', 'Đã đổi địa chỉ mặc định!');
    }
}
