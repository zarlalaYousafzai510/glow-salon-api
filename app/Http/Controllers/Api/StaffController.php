<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StaffController extends Controller
{
    // Display all staff members
    public function index()
    {
        $staff = DB::table('staff')->get();

        return response()->json([
            'success' => true,
            'data' => $staff
        ], 200);
    }

    // Get availability for a specific date
    public function getAvailability(Request $request, string $id)
    {
        $validated = $request->validate([
            'date' => 'required|date',
        ]);

        $staff = DB::table('staff')
            ->where('id', $id)
            ->first();

        if (!$staff) {
            return response()->json([
                'success' => false,
                'message' => 'Staff member not found.'
            ], 404);
        }

        $availability = DB::table('staff_availabilities')
            ->where('staff_id', $id)
            ->where('availability_date', $validated['date'])
            ->first();

        return response()->json([
            'success' => true,
            'data' => [
                'staff_id' => $id,
                'date' => $validated['date'],
                'is_available' => $availability
                    ? (bool) $availability->is_available
                    : true,
            ]
        ], 200);
    }

    // Update availability for a specific date
    public function updateAvailability(Request $request, string $id)
    {
        $validated = $request->validate([
            'date' => 'required|date',
            'is_available' => 'required|boolean',
        ]);

        $staff = DB::table('staff')
            ->where('id', $id)
            ->first();

        if (!$staff) {
            return response()->json([
                'success' => false,
                'message' => 'Staff member not found.'
            ], 404);
        }

        DB::table('staff_availabilities')->updateOrInsert(
            [
                'staff_id' => $id,
                'availability_date' => $validated['date'],
            ],
            [
                'is_available' => $validated['is_available'],
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Staff availability updated successfully.',
            'data' => [
                'staff_id' => $id,
                'date' => $validated['date'],
                'is_available' => (bool) $validated['is_available'],
            ]
        ], 200);
    }
}
