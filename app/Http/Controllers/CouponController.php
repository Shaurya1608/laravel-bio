<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CouponController extends Controller
{
    // Admin Dashboard View
    public function index()
    {
        // Saare coupons fetch karke table mein dikhane ke liye
        $coupons = DB::table('coupons')->orderBy('created_at', 'desc')->get();
        return view('admin.coupons.index', compact('coupons'));
    }

    // Coupon Generate aur DB mein Save karne ka Logic
    public function store(Request $request)
    {
        $savedCoupons = [];
        // Agar FREE hai toh discount 0 hoga
        $discount = ($request->is_free == 'yes') ? 0 : $request->discount;

        for ($i = 0; $i < $request->qty; $i++) {
            $finalCode = ($request->qty > 1) ? $request->code . '-' . ($i + 1) : $request->code;

            $data = [
                'coupon_code'    => strtoupper($finalCode),
                'category'       => $request->cat,
                'expiry_date'    => $request->exp,
                'discount_value' => $discount,
                'is_free'        => $request->is_free,
                'status'         => 'active'
            ];

            $data['id'] = \DB::table('coupons')->insertGetId($data);
            $savedCoupons[] = $data;
        }
        return response()->json(['data' => $savedCoupons]);
    }


    public function toggle(Request $request) {
        \DB::table('coupons')->where('id', $request->id)->update(['status' => $request->status]);
        return response()->json(['status' => 'success']);
    }

    // 4. Delete Coupon
    public function delete(Request $request) {
        \DB::table('coupons')->where('id', $request->id)->delete();
        return response()->json(['status' => 'success']);
    }
    public function validateCoupon(Request $request) {
        $coupon = DB::table('coupons')
            ->where('coupon_code', $request->code)
            ->where('category', $request->category)
            ->where('status', 'active')
            ->where('expiry_date', '>=', now())
            ->first();

        if (!$coupon) {
            return response()->json(['valid' => false, 'message' => 'Invalid or expired coupon.']);
        }

        // Example Controller Response
        return response()->json([
            'valid' => true,
            'is_free' => $coupon->is_free,         // 'yes' or 'no'
            'discount_value' => $coupon->discount_value // e.g. 50
        ]);

    }
}
