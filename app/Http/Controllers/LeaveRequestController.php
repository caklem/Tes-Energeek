<?php

namespace App\Http\Controllers;

use App\Models\LeaveRequest;
use App\Models\LeaveBalance;
use App\Models\LeaveType;
use Illuminate\Http\Request;
use Inertia\Inertia;

class LeaveRequestController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Get user's leave requests
        $leaveRequests = LeaveRequest::where('user_id', $user->id)
            ->with(['leaveType:id,name'])
            ->orderBy('created_at', 'desc')
            ->take(20)
            ->get()
            ->map(function ($request) {
                return [
                    'id' => $request->id,
                    'leave_type' => $request->leaveType->name,
                    'start_date' => $request->start_date->format('d M Y'),
                    'end_date' => $request->end_date->format('d M Y'),
                    'total_days' => $request->total_days,
                    'reason' => $request->reason,
                    'status' => $request->status,
                    'created_at' => $request->created_at->format('d M Y'),
                ];
            });

        // Get leave types
        $leaveTypes = LeaveType::all(['id', 'name']);

        // Get user's leave balances
        $leaveBalances = LeaveBalance::where('user_id', $user->id)
            ->where('year', now()->year)
            ->with('leaveType:id,name')
            ->get()
            ->map(function ($balance) {
                return [
                    'id' => $balance->leave_type_id,
                    'name' => $balance->leaveType->name,
                    'total_quota' => $balance->total_quota,
                    'used' => $balance->used,
                    'remaining' => $balance->total_quota - $balance->used,
                ];
            });

        $stats = [
            'total_requests' => LeaveRequest::where('user_id', $user->id)->count(),
            'pending_requests' => LeaveRequest::where('user_id', $user->id)->where('status', 'pending')->count(),
            'approved_requests' => LeaveRequest::where('user_id', $user->id)->where('status', 'approved')->count(),
        ];

        return Inertia::render('LeaveRequest', [
            'leaveRequests' => $leaveRequests,
            'leaveTypes' => $leaveTypes,
            'leaveBalances' => $leaveBalances,
            'stats' => $stats,
        ]);
    }
    public function approve(Request $request, $id)
    {
        $admin = auth()->user();

        $leave = LeaveRequest::find($id);

        if (!$leave) {
            return response()->json([
                'message' => 'Leave request tidak ditemukan'
            ], 404);
        }

        if ($leave->status !== 'pending') {
            return response()->json([
                'message' => 'Hanya request pending yang bisa di-approve'
            ], 400);
        }

        // ambil balance
        $balance = LeaveBalance::where('user_id', $leave->user_id)
            ->where('leave_type_id', $leave->leave_type_id)
            ->where('year', now()->year)
            ->first();

        if (!$balance) {
            return response()->json([
                'message' => 'Leave balance tidak ditemukan'
            ], 400);
        }

        // potong quota
        $balance->used += $leave->total_days;
        $balance->save();

        // update leave
        $leave->status = 'approved';
        $leave->responded_by = $admin->id;
        $leave->responded_at = now();
        $leave->save();

        return response()->json([
            'message' => 'Leave berhasil di-approve'
        ]);
    }

    public function reject(Request $request, $id)
    {
        $admin = auth()->user();

        $leave = LeaveRequest::find($id);

        if (!$leave) {
            return response()->json([
                'message' => 'Leave request tidak ditemukan'
            ], 404);
        }

        if ($leave->status !== 'pending') {
            return response()->json([
                'message' => 'Hanya request pending yang bisa di-reject'
            ], 400);
        }

        $leave->status = 'rejected';
        $leave->responded_by = $admin->id;
        $leave->responded_at = now();
        $leave->save();

        return response()->json([
            'message' => 'Leave berhasil di-reject'
        ]);
    }

    public function cancel($id)
{
    $user = auth()->user();

    $leave = \App\Models\LeaveRequest::where('id', $id)
        ->where('user_id', $user->id)
        ->first();

    if (!$leave) {
        return response()->json([
            'message' => 'Data tidak ditemukan'
        ], 404);
    }

    if ($leave->status !== 'pending') {
        return response()->json([
            'message' => 'Hanya request pending yang bisa di-cancel'
        ], 400);
    }

    $leave->status = 'cancelled';
    $leave->save();

    return response()->json([
        'message' => 'Leave berhasil di-cancel'
    ]);
}

public function destroy($id)
{
    $user = auth()->user();

    $leave = \App\Models\LeaveRequest::find($id);

    if (!$leave) {
        return response()->json([
            'message' => 'Data tidak ditemukan'
        ], 404);
    }

    if ($leave->status === 'pending') {
        return response()->json([
            'message' => 'Request pending tidak bisa dihapus'
        ], 400);
    }

    // user hanya bisa hapus miliknya sendiri
    if ($leave->user_id !== $user->id) {
        return response()->json([
            'message' => 'Tidak punya akses'
        ], 403);
    }

    $leave->delete();

    return response()->json([
        'message' => 'Data berhasil dihapus (soft delete)'
    ]);
}

public function history()
{
    $user = auth()->user();

    $data = \App\Models\LeaveRequest::where('user_id', $user->id)
        ->with(['user:id,name,email', 'leaveType:id,name'])
        ->latest()
        ->get();

    return response()->json([
        'user'  => $user->email,
        'data'  => $data,
    ]);
}

    public function store(Request $request)
    {
        try {
            $user = auth()->user();

            // VALIDASI BASIC
            $request->validate([
                'leave_type_id' => 'required|exists:leave_types,id',
                'start_date' => 'required|date',
                'end_date' => 'required|date',
                'reason' => 'required|string'
            ]);

            // VALIDASI TANGGAL
            if ($request->start_date > $request->end_date) {
                return response()->json([
                    'message' => 'Start date tidak boleh lebih dari end date'
                ], 400);
            }

            if ($request->start_date < now()->toDateString()) {
                return response()->json([
                    'message' => 'Tidak boleh mengajukan cuti di masa lalu'
                ], 400);
            }

            // HITUNG TOTAL HARI
            $totalDays = (strtotime($request->end_date) - strtotime($request->start_date)) / 86400 + 1;

            // CEK QUOTA
            $balance = LeaveBalance::where('user_id', $user->id)
                ->where('leave_type_id', $request->leave_type_id)
                ->where('year', now()->year)
                ->first();

            $remaining = $balance->total_quota - $balance->used;

            if ($remaining < $totalDays) {
                return response()->json([
                    'message' => 'Quota tidak mencukupi'
                ], 400);
            }

            // CEK OVERLAP
            $overlap = LeaveRequest::where('user_id', $user->id)
                ->whereIn('status', ['pending', 'approved'])
                ->where(function ($q) use ($request) {
                    $q->whereBetween('start_date', [$request->start_date, $request->end_date])
                      ->orWhereBetween('end_date', [$request->start_date, $request->end_date]);
                })
                ->exists();

            if ($overlap) {
                return response()->json([
                    'message' => 'Tanggal cuti bentrok dengan request lain'
                ], 400);
            }

            // SIMPAN
            $leave = LeaveRequest::create([
                'user_id' => $user->id,
                'leave_type_id' => $request->leave_type_id,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'total_days' => $totalDays,
                'reason' => $request->reason,
                'status' => 'pending'
            ]);

            return response()->json([
                'message' => 'Leave request berhasil dibuat',
                'data' => $leave
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage(),
                'line' => $e->getLine()
            ], 500);
        }
    }
}
