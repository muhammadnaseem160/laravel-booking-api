<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBookingRequest;
use App\Http\Requests\UpdateBookingStatusRequest;
use App\Http\Resources\BookingResource;
use App\Models\Booking;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Booking::with(['user', 'service'])->latest();

        // Customers see only their own bookings, admins see all.
        if (! $request->user()->is_admin) {
            $query->where('user_id', $request->user()->id);
        }

        return response()->json(['data' => BookingResource::collection($query->get())]);
    }

    public function store(StoreBookingRequest $request): JsonResponse
    {
        $data = $request->validated();

        // Prevent double-booking the same service at the same slot.
        $slotTaken = Booking::where('service_id', $data['service_id'])
            ->where('booking_date', $data['booking_date'])
            ->where('booking_time', $data['booking_time'])
            ->whereIn('status', ['pending', 'confirmed'])
            ->exists();

        if ($slotTaken) {
            return response()->json([
                'message' => 'This time slot is already booked for the selected service.',
            ], 422);
        }

        $booking = Booking::create([
            ...$data,
            'user_id' => $request->user()->id,
            'status' => 'pending',
        ]);

        return response()->json([
            'message' => 'Booking created.',
            'data' => new BookingResource($booking->load(['user', 'service'])),
        ], 201);
    }

    public function show(Request $request, Booking $booking): JsonResponse
    {
        $this->ensureOwnerOrAdmin($request, $booking);

        return response()->json([
            'data' => new BookingResource($booking->load(['user', 'service'])),
        ]);
    }

    public function cancel(Request $request, Booking $booking): JsonResponse
    {
        $this->ensureOwnerOrAdmin($request, $booking);
        $booking->update(['status' => 'cancelled']);

        return response()->json([
            'message' => 'Booking cancelled.',
            'data' => new BookingResource($booking->load(['user', 'service'])),
        ]);
    }

    public function updateStatus(UpdateBookingStatusRequest $request, Booking $booking): JsonResponse
    {
        abort_unless($request->user()->is_admin, 403, 'Admin access required.');
        $booking->update(['status' => $request->validated()['status']]);

        return response()->json([
            'message' => 'Booking status updated.',
            'data' => new BookingResource($booking->load(['user', 'service'])),
        ]);
    }

    private function ensureOwnerOrAdmin(Request $request, Booking $booking): void
    {
        abort_unless(
            $request->user()->is_admin || $booking->user_id === $request->user()->id,
            403,
            'You cannot access this booking.'
        );
    }
}
