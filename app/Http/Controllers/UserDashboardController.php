<?php

namespace App\Http\Controllers;

use App\Models\LeaveRequest;
use App\Models\LeaveBalance;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;

class UserDashboardController extends Controller
{
    public function index(Request $request)
    {
        $authenticatedUser = auth()->user();
        $userId = $request->query('user_id');

        // Determine which user's data to display
        if ($userId) {
            // If user_id param provided, verify it's a valid user
            $user = User::findOrFail($userId);
        } else {
            // Otherwise use authenticated user's data
            $user = $authenticatedUser;
        }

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
            'viewingUser' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
            ],
            'isAdminViewing' => $userId !== null,
        ]);
    }
}
