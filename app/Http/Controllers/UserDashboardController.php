<?php

namespace App\Http\Controllers;

use App\Models\LeaveRequest;
use App\Models\LeaveBalance;
use Illuminate\Http\Request;
use Inertia\Inertia;

class UserDashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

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

        // Get user's request statistics
        $stats = [
            'total_requests' => LeaveRequest::where('user_id', $user->id)->count(),
            'pending_requests' => LeaveRequest::where('user_id', $user->id)->where('status', 'pending')->count(),
            'approved_requests' => LeaveRequest::where('user_id', $user->id)->where('status', 'approved')->count(),
            'rejected_requests' => LeaveRequest::where('user_id', $user->id)->where('status', 'rejected')->count(),
        ];

        return Inertia::render('UserDashboard', [
            'leaveBalances' => $leaveBalances,
            'stats' => $stats,
        ]);
    }
}
