<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\RefundResource;
use App\Models\Refund;
use App\Notifications\RefundApprovedNotification;
use App\Notifications\RefundRejectedNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RefundController extends Controller
{
    public function index()
    {
        $refunds = Refund::with(['booking', 'user'])->get();

        return RefundResource::collection($refunds);
    }

    public function show($refundId)
    {
        $refund = Refund::with(['booking', 'user'])->findOrFail($refundId);

        return new RefundResource($refund);
    }

    public function update(Request $request, $refundId)
    {
        $validated = $request->validate([
            'status' => 'required|in:approved,rejected',
            'rejection_reason' => 'required_if:status,rejected|nullable|string|max:255',
        ]);

        $refund = DB::transaction(function () use ($refundId, $validated) {
            $refund = Refund::whereKey($refundId)
                ->lockForUpdate()
                ->firstOrFail();

            if ($refund->status !== 'pending') {
                abort(409, 'This refund has already been processed.');
            }

            $refund->status = $validated['status'];

            if ($validated['status'] === 'approved') {
                $refund->refunded_at = now();
                $refund->rejection_reason = null;
            } else {
                $refund->refunded_at = null;
                $refund->rejection_reason = $validated['rejection_reason'];
            }

            $refund->save();

            return $refund;
        });

        try {
            if ($refund->status === 'approved') {
                $refund->user->notify(new RefundApprovedNotification($refund));
            } else {
                $refund->user->notify(new RefundRejectedNotification($refund));
            }
        } catch (\Throwable $e) {
            report($e);
        }

        return new RefundResource($refund);
    }
}
