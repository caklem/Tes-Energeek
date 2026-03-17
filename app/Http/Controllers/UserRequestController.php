<?php

namespace App\Http\Controllers;

use App\Models\LeaveBalance;
use App\Models\LeaveRequest;
use App\Models\LeaveType;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;

class UserRequestController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $leaveTypes = LeaveType::select('id', 'name')->get();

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

        return Inertia::render('UserRequest', [
            'leaveTypes' => $leaveTypes,
            'leaveBalances' => $leaveBalances,
        ]);
    }

    public function store(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'leave_type_id' => 'required|exists:leave_types,id',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string|max:500',
        ]);

        $startDate = Carbon::parse($request->start_date);
        $endDate = Carbon::parse($request->end_date);
        $totalDays = $startDate->diffInDays($endDate) + 1;

        DB::beginTransaction();

        try {
            $leaveBalance = LeaveBalance::where('user_id', $user->id)
                ->where('leave_type_id', $request->leave_type_id)
                ->where('year', now()->year)
                ->first();

            if (! $leaveBalance) {
                return redirect()->back()->withErrors([
                    'message' => 'Kuota cuti tidak ditemukan untuk jenis cuti yang dipilih.',
                ]);
            }

            $remainingBalance = $leaveBalance->total_quota - $leaveBalance->used;

            if ($remainingBalance < $totalDays) {
                return redirect()->back()->withErrors([
                    'message' => "Kuota cuti tidak cukup. Sisa {$remainingBalance} hari, pengajuan {$totalDays} hari.",
                ]);
            }

            $overlapping = LeaveRequest::where('user_id', $user->id)
                ->where(function ($query) use ($startDate, $endDate) {
                    $query->whereBetween('start_date', [$startDate, $endDate])
                        ->orWhereBetween('end_date', [$startDate, $endDate])
                        ->orWhere(function ($q) use ($startDate, $endDate) {
                            $q->where('start_date', '<=', $startDate)
                                ->where('end_date', '>=', $endDate);
                        });
                })
                ->whereIn('status', ['pending', 'approved'])
                ->exists();

            if ($overlapping) {
                return redirect()->back()->withErrors([
                    'message' => 'Tanggal pengajuan bentrok dengan cuti pending/approved yang sudah ada.',
                ]);
            }

            $leaveRequest = LeaveRequest::create([
                'user_id' => $user->id,
                'leave_type_id' => $request->leave_type_id,
                'start_date' => $startDate,
                'end_date' => $endDate,
                'total_days' => $totalDays,
                'reason' => $request->reason,
                'status' => 'pending',
            ]);

            DB::commit();

            return redirect()->route('user.request')
                ->with('success', 'Permohonan cuti berhasil terkirim.')
                ->with('pending_notice', "Pengajuan #{$leaveRequest->id} berstatus pending dan menunggu persetujuan admin.");
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Error creating leave request: '.$e->getMessage());

            return redirect()->back()->withErrors([
                'message' => 'Gagal mengirim pengajuan cuti. Silakan coba lagi.',
            ]);
        }
    }
}
