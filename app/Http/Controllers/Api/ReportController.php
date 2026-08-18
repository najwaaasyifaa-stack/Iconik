<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    // READ - Semua user bisa lihat
    public function attendance(Request $request)
    {
        $request->validate([
            'date' => 'nullable|date',
            'month' => 'nullable|date_format:Y-m',
            'department' => 'nullable|string',
            'status' => 'nullable|in:present,permit,sick,leave,absent',
        ]);

        $query = Attendance::with('employee');

        // Filter berdasarkan tanggal
        if ($request->filled('date')) {
            $query->whereDate('date', $request->date);
        }

        // Filter berdasarkan bulan
        if ($request->filled('month')) {
            $query->where('date', 'like', $request->month . '%');
        }

        // Filter berdasarkan divisi
        if ($request->filled('department')) {
            $query->whereHas('employee', function ($q) use ($request) {
                $q->where('department', $request->department);
            });
        }

        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $attendances = $query
            ->orderBy('date', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Laporan kehadiran berhasil diambil',
            'total' => $attendances->count(),
            'data' => $attendances,
        ]);
    }

    // CREATE - Hanya Admin
    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'date' => 'required|date',
            'status' => 'required|in:present,permit,sick,leave,absent',
            'notes' => 'nullable|string',
        ]);

        $attendance = Attendance::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Kehadiran berhasil ditambahkan',
            'data' => $attendance,
        ], 201);
    }

    // UPDATE - Hanya Admin
    public function update(Request $request, Attendance $attendance)
    {
        $validated = $request->validate([
            'status' => 'required|in:present,permit,sick,leave,absent',
            'notes' => 'nullable|string',
        ]);

        $attendance->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Kehadiran berhasil diubah',
            'data' => $attendance,
        ]);
    }

    // DELETE - Hanya Admin
    public function destroy(Attendance $attendance)
    {
        $attendance->delete();

        return response()->json([
            'success' => true,
            'message' => 'Kehadiran berhasil dihapus',
        ]);
    }
}