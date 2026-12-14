<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\BookingResource;
use App\Models\Booking;
use App\Models\Tour;
use App\Models\Travel;

class BookingController extends Controller
{
    public function index()
    {
        $bookedList = Booking::with([
            'travel',
            'tour' => fn($query) => $query->withAvg('ratings', 'rating'),
        ])
            ->where('user_id', auth('sanctum')->id())
            ->paginate();

        return BookingResource::collection($bookedList);
    }

    public function store($tourSlug)
    {
        $tour = Tour::where('slug', $tourSlug)->firstOrFail();
        $travel = $tour->travel;
        $user = auth('sanctum')->user();

        $hasActiveBooking = Booking::where('user_id', $user->id)
            ->where('tour_id', $tour->id)
            ->whereIn('status', ['pending', 'confirmed'])
            ->exists();

        if ($hasActiveBooking) {
            return response()->json([
                'message' => 'You have already booked this tour'
            ], 409);
        }

        $newBooking = Booking::create([
            'user_id' => $user->id,
            'travel_id' => $travel->id,
            'tour_id' => $tour->id,
            'status' => 'pending'
        ]);

        return response()->json([
            'message' => 'Booking created successfully',
            'data' => new BookingResource($newBooking)
        ], 201);
    }

    public function cancel($tourSlug)
    {
        $user = auth('sanctum')->user();

        $booking = Booking::where('user_id', $user->id)
            ->whereHas('tour', function ($query) use ($tourSlug) {
                $query->where('slug', $tourSlug);
            })
            ->latest()
            ->first();

        if (! $booking) {
            return response()->json([
                'message' => 'Booking not found.'
            ], 404);
        }

        if ($booking->status === 'canceled') {
            return response()->json([
                'message' => 'This booking has already been canceled.'
            ], 409);
        }

        $booking->status = 'canceled';
        $booking->save();

        return response()->json([
            'message' => 'Booking has been successfully canceled.',
            'data' => new BookingResource($booking)
        ]);
    }
}
