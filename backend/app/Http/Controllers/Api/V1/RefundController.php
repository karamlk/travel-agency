<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\RefundResource;
use App\Models\Booking;
use App\Models\Refund;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RefundController extends Controller
{

    public function index()
    {
        $refunds = Refund::with(['user', 'booking'])->where('user_id', auth('sanctum')->user()->id)->get();

        return RefundResource::collection($refunds);
    }

    public function store(Request $request, $bookingId)
    {
        $request->validate([
            'refund_reason' => [
                'required',
                'string',
                Rule::in([
                    'weather',
                    'health_issue',
                    'provider_cancellation',
                    'personal_emergency',
                    'booking_error',
                    'visa_problem',
                    'payment_issue',
                    'schedule_conflict',
                    'other',
                ]),
            ],
        ]);

        $booking = Booking::with('tour')
            ->where('user_id', auth('sanctum')->id())
            ->findOrFail($bookingId);

        if ($booking->status !== 'canceled') {
            return response()->json([
                'message' => 'Refunds can only be requested for canceled bookings.'
            ], 400);
        }

        if (Refund::where('booking_id', $bookingId)->exists()) {
            return response()->json(['message' => 'Refund already requested.'], 409);
        }

        $refund = Refund::create([
            'booking_id' => $bookingId,
            'status' => 'pending',
            'user_id' => auth('sanctum')->user()->id,
            'refund_amount' => $booking->tour->price,
            'refund_reason' => $request->input('refund_reason'),
        ]);

        return new RefundResource($refund);
    }

    public function show($refundId)
    {
        $refund = Refund::with(['booking', 'user'])->where('user_id', auth('sanctum')->user()->id)->findOrFail($refundId);

        return new RefundResource($refund);
    }
}
