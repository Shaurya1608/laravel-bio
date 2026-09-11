<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StallController extends Controller
{
    /**
     * GET /api/available-stalls
     */
    public function available(): JsonResponse
    {
        $phase4Enabled = (bool) DB::table('settings')
            ->where('name', 'phase4_enabled')
            ->value('value');

        $query = DB::table('exhibition_stalls')
            ->where('is_booked', 0)
            ->select([
                'stall_code',
                'stall_type',
                'width_m',
                'length_m',
                'area_sqm',
                'price_inr',
                'is_reserved',
                'phase',
                'has_pillar',
            ])
            ->orderBy('stall_type')
            ->orderBy('stall_code');

        if (!$phase4Enabled) {
            $query->where('phase', 'open');
        }

        return response()->json($query->get());
    }

    /**
     * Mark stalls as booked after successful Razorpay payment.
     * Call this from your store2() method.
     *
     * Usage in store2():
     *   $stalls = json_decode($request->input('stalls'), true);
     *   (new StallController)->markBooked($request);
     */
    public function markBooked(Request $request): JsonResponse
    {
        $stalls = json_decode($request->input('stalls', '[]'), true);

        if (!empty($stalls)) {
            $codes = collect($stalls)->pluck('code')->filter()->values()->toArray();

            if (!empty($codes)) {
                DB::table('exhibition_stalls')
                    ->whereIn('stall_code', $codes)
                    ->update(['is_booked' => 1]);
            }
        }

        return response()->json(['success' => true]);
    }

    /**
     * Release stalls back to available (refund / payment failure).
     *
     * Usage:
     *   (new StallController)->releaseBooked(['A-02', 'B-29']);
     */
    public function releaseBooked(array $codes): void
    {
        if (!empty($codes)) {
            DB::table('exhibition_stalls')
                ->whereIn('stall_code', $codes)
                ->update(['is_booked' => 0]);
        }
    }
}