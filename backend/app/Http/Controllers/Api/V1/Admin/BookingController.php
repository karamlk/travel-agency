<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\BookingResource;
use App\Models\Booking;
use App\Notifications\BookingConfirmedNotification;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::with([
            'travel',
            'user',
            'tour' => fn($query) => $query->withAvg('ratings', 'rating'),
        ])->get();
        
        return BookingResource::collection($bookings);
    }

    public function getCustomersForTravel($travelId)
    {
        $bookings = Booking::where('travel_id', $travelId)
            ->with([
                'user',
                'travel',
                'tour' => fn($query) => $query->withAvg('ratings', 'rating'),
            ])
            ->latest()
            ->get();


        return BookingResource::collection($bookings);
    }

    public function getCustomersForTour($tourId)
    {
        $bookings = Booking::where('tour_id', $tourId)
            ->with([
                'user',
                'travel',
                'tour' => fn($query) => $query->withAvg('ratings', 'rating'),
            ])
            ->latest()
            ->get();


        return BookingResource::collection($bookings);
    }

    public function confirmBooking($bookingId)
    {
        $booking = DB::transaction(function () use ($bookingId) {
            $booking = Booking::whereKey($bookingId)
                ->lockForUpdate()
                ->firstOrFail();

            if ($booking->status !== 'pending') {
                abort(409, 'Booking cannot be confirmed because it is not pending.');
            }

            $booking->status = 'confirmed';
            $booking->save();

            return $booking;
        });

        try {
            $booking->user->notify(new BookingConfirmedNotification($booking));
        } catch (\Throwable $e) {
            report($e);
        }

        return response()->json([
            'message' => 'Booking confirmed successfully.',
            'booking' => new BookingResource($booking)
        ]);
    }
}
