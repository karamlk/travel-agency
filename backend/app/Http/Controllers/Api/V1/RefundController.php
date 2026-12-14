<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\RefundResource;
use App\Models\Booking;
use App\Models\Refund;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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
        $validated = $request->validate([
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

        $refund = DB::transaction(function () use ($bookingId, $validated) {
            $booking = Booking::with('tour')
                ->where('user_id', auth('sanctum')->id())
                ->lockForUpdate()
                ->findOrFail($bookingId);

            if ($booking->status !== 'canceled') {
                abort(409, 'Refunds can only be requested for canceled bookings.');
            }

            if (Refund::where('booking_id', $booking->id)->exists()) {
                abort(409, 'Refund already requested.');
            }

            return Refund::create([
                'booking_id' => $booking->id,
                'status' => 'pending',
                'user_id' => auth('sanctum')->id(),
                'refund_amount' => $booking->tour->price,
                'refund_reason' => $validated['refund_reason'],
            ]);
        });

        $refund->load(['booking', 'user']);

        return (new RefundResource($refund))->response()->setStatusCode(201);
    }

    public function show($refundId)
    {
        $refund = Refund::with(['booking', 'user'])->where('user_id', auth('sanctum')->user()->id)->findOrFail($refundId);

        return new RefundResource($refund);
    }
}
