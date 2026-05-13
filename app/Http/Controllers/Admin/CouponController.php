<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    public function index()
    {
        $coupons = Coupon::latest()->paginate(20);
        return view('admin.coupons.index', compact('coupons'));
    }

    public function create()
    {
        return view('admin.coupons.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'code'      => ['required', 'string', 'max:50', function ($attribute, $value, $fail) {
                if (Coupon::where('code', strtoupper($value))->exists()) {
                    $fail('The coupon code has already been taken.');
                }
            }],
            'type'      => 'required|in:flat,percent',
            'discount'  => 'required|numeric|min:1|max:99999',
            'min_order' => 'nullable|numeric|min:0',
            'max_uses'  => 'nullable|integer|min:0',
            'expires_at' => 'nullable|date|after:today',
        ]);

        Coupon::create([
            'code'      => strtoupper($request->code),
            'type'      => $request->type,
            'discount'  => $request->discount,
            'min_order' => $request->min_order ?? 0,
            'max_uses'  => $request->max_uses ?? 0,
            'expires_at' => $request->expires_at,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.coupons.index')
            ->with('success', 'Coupon created successfully.');
    }

    public function edit(Coupon $coupon)
    {
        return view('admin.coupons.edit', compact('coupon'));
    }

    public function update(Request $request, Coupon $coupon)
    {
        $request->validate([
            'code'      => ['required', 'string', 'max:50', function ($attribute, $value, $fail) use ($coupon) {
                if (Coupon::where('code', strtoupper($value))->where('_id', '!=', $coupon->id)->exists()) {
                    $fail('The coupon code has already been taken.');
                }
            }],
            'type'      => 'required|in:flat,percent',
            'discount'  => 'required|numeric|min:1',
            'min_order' => 'nullable|numeric|min:0',
            'max_uses'  => 'nullable|integer|min:0',
            'expires_at' => 'nullable|date',
        ]);

        $coupon->update([
            'code'      => strtoupper($request->code),
            'type'      => $request->type,
            'discount'  => $request->discount,
            'min_order' => $request->min_order ?? 0,
            'max_uses'  => $request->max_uses ?? 0,
            'expires_at' => $request->expires_at,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.coupons.index')
            ->with('success', 'Coupon updated.');
    }

    public function destroy(Coupon $coupon)
    {
        $coupon->delete();
        return redirect()->route('admin.coupons.index')->with('success', 'Coupon deleted.');
    }

    public function toggle(Coupon $coupon)
    {
        $coupon->update(['is_active' => !$coupon->is_active]);
        $status = $coupon->is_active ? 'activated' : 'deactivated';
        return redirect()->back()->with('success', "Coupon {$status}.");
    }
}
