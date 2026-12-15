<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StaffController extends Controller
{
    // Display active staff members
    public function index()
    {
        $staff = DB::table('staff')
            ->where('is_active', true)
            ->get();

        return response()->json([
            'success' => true,
            'data' => $staff
        ], 200);
    }

    // Admin: update staff availability
    public function updateAvailability(Request $request, string $id)
    {
        $validated = $request->validate([
            'is_active' => 'required|boolean',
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

        DB::table('staff')
            ->where('id', $id)
            ->update([
                'is_active' => $validated['is_active'],
                'updated_at' => now(),
            ]);

        return response()->json([
            'success' => true,
            'message' => 'Staff availability updated successfully.',
            'data' => DB::table('staff')->where('id', $id)->first()
        ], 200);
    }
}

