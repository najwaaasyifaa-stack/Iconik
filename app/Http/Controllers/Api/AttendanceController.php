<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    // GET /api/attendances
    public function index()
    {
        $attendances = Attendance::with('employee')
            ->latest('date')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Data kehadiran berhasil diambil',
            'data' => $attendances,
        ]);
    }

    // POST /api/attendances
    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'date' => 'required|date',
            'check_in' => 'nullable|date_format:H:i',
            'check_out' => 'nullable|date_format:H:i',
            'status' => 'required|in:present,permit,sick,leave,absent',
            'note' => 'nullable|string',
        ]);

        $attendance = Attendance::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Data kehadiran berhasil ditambahkan',
            'data' => $attendance->load('employee'),
        ], 201);
    }

    // GET /api/attendances/{id}
    public function show(string $id)
    {
        $attendance = Attendance::with('employee')->find($id);

        if (!$attendance) {
            return response()->json([
                'success' => false,
                'message' => 'Data kehadiran tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Data kehadiran berhasil diambil',
            'data' => $attendance,
        ]);
    }

    // PUT /api/attendances/{id}
    public function update(Request $request, string $id)
    {
        $attendance = Attendance::find($id);

        if (!$attendance) {
            return response()->json([
                'success' => false,
                'message' => 'Data kehadiran tidak ditemukan',
            ], 404);
        }

        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'date' => 'required|date',
            'check_in' => 'nullable|date_format:H:i',
            'check_out' => 'nullable|date_format:H:i',
            'status' => 'required|in:present,permit,sick,leave,absent',
            'note' => 'nullable|string',
        ]);

        $attendance->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Data kehadiran berhasil diperbarui',
            'data' => $attendance->load('employee'),
        ]);
    }

    // DELETE /api/attendances/{id}
    public function destroy(string $id)
    {
        $attendance = Attendance::find($id);

        if (!$attendance) {
            return response()->json([
                'success' => false,
                'message' => 'Data kehadiran tidak ditemukan',
            ], 404);
        }

        $attendance->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data kehadiran berhasil dihapus',
        ]);
    }
}