<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class BookingController extends Controller
{
    // Display all bookings
    public function index()
    {
        $bookings = DB::table('bookings')
            ->join('services', 'bookings.service_id', '=', 'services.id')
            ->join('staff', 'bookings.staff_id', '=', 'staff.id')
            ->select(
                'bookings.*',
                'services.name as service_name',
                'staff.name as staff_name'
            )
            ->orderBy('bookings.booking_date')
            ->orderBy('bookings.start_time')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $bookings
        ], 200);
    }

    // Create a new booking
    public function store(Request $request)
    {
        $validated = $request->validate([
            'service_id' => 'required|exists:services,id',
            'staff_id' => 'required|exists:staff,id',
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'nullable|string|max:20',
            'booking_date' => 'required|date|after_or_equal:today',
            'start_time' => 'required|date_format:H:i',
        ]);

        return DB::transaction(function () use ($validated) {

            $service = DB::table('services')
                ->where('id', $validated['service_id'])
                ->where('is_active', true)
                ->first();

            if (!$service) {
                return response()->json([
                    'success' => false,
                    'message' => 'This service is not available.'
                ], 422);
            }

            $staff = DB::table('staff')
                ->where('id', $validated['staff_id'])
                ->where('is_active', true)
                ->lockForUpdate()
                ->first();

            if (!$staff) {
                return response()->json([
                    'success' => false,
                    'message' => 'This staff member is not available.'
                ], 422);
            }

            $startTime = Carbon::createFromFormat(
                'H:i',
                $validated['start_time']
            );

            $endTime = $startTime->copy()
                ->addMinutes($service->duration_minutes)
                ->format('H:i:s');

            // Check salon opening hours: 9 AM to 8 PM
            if (
                $startTime->format('H:i') < '09:00'
                || $endTime > '20:00:00'
            ) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bookings are only allowed between 09:00 AM and 08:00 PM.'
                ], 422);
            }

            // Check that the booking time is in the future
            if (
                $validated['booking_date'] === now()->toDateString()
                && $startTime->format('H:i:s') <= now()->format('H:i:s')
            ) {
                return response()->json([
                    'success' => false,
                    'message' => 'Please select a future time.'
                ], 422);
            }

            // Check for overlapping bookings
            $conflict = DB::table('bookings')
                ->where('staff_id', $validated['staff_id'])
                ->where('booking_date', $validated['booking_date'])
                ->where('status', '!=', 'cancelled')
                ->where('start_time', '<', $endTime)
                ->where('end_time', '>', $startTime->format('H:i:s'))
                ->exists();

            if ($conflict) {
                return response()->json([
                    'success' => false,
                    'message' => 'This staff member already has a booking at that time.'
                ], 422);
            }

            // Insert booking
            $bookingId = DB::table('bookings')->insertGetId([
                'service_id' => $validated['service_id'],
                'staff_id' => $validated['staff_id'],
                'customer_name' => $validated['customer_name'],
                'customer_email' => $validated['customer_email'],
                'customer_phone' => $validated['customer_phone'] ?? null,
                'booking_date' => $validated['booking_date'],
                'start_time' => $startTime->format('H:i:s'),
                'end_time' => $endTime,
                'status' => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $booking = DB::table('bookings')
                ->where('id', $bookingId)
                ->first();

            return response()->json([
                'success' => true,
                'message' => 'Booking created successfully.',
                'data' => $booking
            ], 201);
        });
    }

    // Display one booking
    public function show(string $id)
    {
        $booking = DB::table('bookings')
            ->join('services', 'bookings.service_id', '=', 'services.id')
            ->join('staff', 'bookings.staff_id', '=', 'staff.id')
            ->select(
                'bookings.*',
                'services.name as service_name',
                'staff.name as staff_name'
            )
            ->where('bookings.id', $id)
            ->first();

        if (!$booking) {
            return response()->json([
                'success' => false,
                'message' => 'Booking not found.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $booking
        ], 200);
    }

    // Update an existing booking
    public function update(Request $request, string $id)
    {
        $booking = DB::table('bookings')
            ->where('id', $id)
            ->first();

        if (!$booking) {
            return response()->json([
                'success' => false,
                'message' => 'Booking not found.'
            ], 404);
        }

        $validated = $request->validate([
            'service_id' => 'required|exists:services,id',
            'staff_id' => 'required|exists:staff,id',
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'nullable|string|max:20',
            'booking_date' => 'required|date|after_or_equal:today',
            'start_time' => 'required|date_format:H:i',
            'status' => 'sometimes|in:pending,confirmed,cancelled,completed',
        ]);

        // Keep the existing status if no new status is provided
        $newStatus = $validated['status'] ?? $booking->status;

        return DB::transaction(function () use ($validated, $id, $newStatus) {

            $service = DB::table('services')
                ->where('id', $validated['service_id'])
                ->where('is_active', true)
                ->first();

            if (!$service) {
                return response()->json([
                    'success' => false,
                    'message' => 'This service is not available.'
                ], 422);
            }

            $staff = DB::table('staff')
                ->where('id', $validated['staff_id'])
                ->where('is_active', true)
                ->lockForUpdate()
                ->first();

            if (!$staff) {
                return response()->json([
                    'success' => false,
                    'message' => 'This staff member is not available.'
                ], 422);
            }

            $startTime = Carbon::createFromFormat(
                'H:i',
                $validated['start_time']
            );

            $endTime = $startTime->copy()
                ->addMinutes($service->duration_minutes)
                ->format('H:i:s');

            // Check salon opening hours unless booking is cancelled
            if ($newStatus !== 'cancelled') {

                if (
                    $startTime->format('H:i') < '09:00'
                    || $endTime > '20:00:00'
                ) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Bookings are only allowed between 09:00 AM and 08:00 PM.'
                    ], 422);
                }

                // Check that the booking time is in the future
                if (
                    $validated['booking_date'] === now()->toDateString()
                    && $startTime->format('H:i:s') <= now()->format('H:i:s')
                ) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Please select a future time.'
                    ], 422);
                }

                // Check for overlapping bookings
                $conflict = DB::table('bookings')
                    ->where('staff_id', $validated['staff_id'])
                    ->where('booking_date', $validated['booking_date'])
                    ->where('id', '!=', $id)
                    ->where('status', '!=', 'cancelled')
                    ->where('start_time', '<', $endTime)
                    ->where('end_time', '>', $startTime->format('H:i:s'))
                    ->exists();

                if ($conflict) {
                    return response()->json([
                        'success' => false,
                        'message' => 'This staff member already has a booking at that time.'
                    ], 422);
                }
            }

            // Update booking
            DB::table('bookings')
                ->where('id', $id)
                ->update([
                    'service_id' => $validated['service_id'],
                    'staff_id' => $validated['staff_id'],
                    'customer_name' => $validated['customer_name'],
                    'customer_email' => $validated['customer_email'],
                    'customer_phone' => $validated['customer_phone'] ?? null,
                    'booking_date' => $validated['booking_date'],
                    'start_time' => $startTime->format('H:i:s'),
                    'end_time' => $endTime,
                    'status' => $newStatus,
                    'updated_at' => now(),
                ]);

            $updatedBooking = DB::table('bookings')
                ->where('id', $id)
                ->first();

            return response()->json([
                'success' => true,
                'message' => 'Booking updated successfully.',
                'data' => $updatedBooking
            ], 200);
        });
    }

    // Delete a booking
    public function destroy(string $id)
    {
        $booking = DB::table('bookings')
            ->where('id', $id)
            ->first();

        if (!$booking) {
            return response()->json([
                'success' => false,
                'message' => 'Booking not found.'
            ], 404);
        }

        DB::table('bookings')
            ->where('id', $id)
            ->delete();

        return response()->json([
            'success' => true,
            'message' => 'Booking deleted successfully.'
        ], 200);
    }
}
