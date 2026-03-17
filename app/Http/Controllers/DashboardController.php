<?php

namespace App\Http\Controllers;

use App\Models\LeaveRequest;
use App\Models\User;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'pending'  => LeaveRequest::where('status', 'pending')->count(),
            'approved' => LeaveRequest::where('status', 'approved')->count(),
            'rejected' => LeaveRequest::where('status', 'rejected')->count(),
        ];

        $pendingRequests = LeaveRequest::with(['user:id,name,email', 'leaveType:id,name'])
            ->where('status', 'pending')
            ->latest()
            ->get()
            ->map(function($r) {
                // Get user's leave balance for this leave type
                $balance = $r->user->leaveBalances()
                    ->where('leave_type_id', $r->leave_type_id)
                    ->where('year', now()->year)
                    ->first();

                $remainingBalance = $balance ? ($balance->total_quota - $balance->used) : 0;

                return [
                    'id'         => $r->id,
                    'user'       => $r->user->name,
                    'user_id'    => $r->user_id,
                    'type'       => $r->leaveType->name,
                    'leave_type_id' => $r->leave_type_id,
                    'start_date' => $r->start_date->format('d/m/Y'),
                    'end_date'   => $r->end_date->format('d/m/Y'),
                    'total_days' => $r->total_days,
                    'reason'     => $r->reason,
                    'status'     => $r->status,
                    'remaining_balance' => $remainingBalance,
                ];
            });

        // All requests history
        $allRequests = LeaveRequest::with(['user:id,name,email', 'leaveType:id,name', 'respondedBy:id,name'])
            ->latest()
            ->take(50) // Limit to last 50 requests
            ->get()
            ->map(function($r) {
                return [
                    'id'         => $r->id,
                    'user'       => $r->user->name,
                    'type'       => $r->leaveType->name,
                    'start_date' => $r->start_date->format('d/m/Y'),
                    'end_date'   => $r->end_date->format('d/m/Y'),
                    'total_days' => $r->total_days,
                    'reason'     => $r->reason,
                    'status'     => $r->status,
                    'responded_by' => $r->respondedBy?->name ?? '-',
                    'responded_at' => $r->responded_at?->format('d/m/Y H:i') ?? '-',
                    'admin_notes' => $r->admin_notes ?? '-',
                    'created_at' => $r->created_at->format('d/m/Y H:i'),
                ];
            });

        // Get all users for role switcher
        $users = User::all(['id', 'name', 'email'])->toArray();

        return Inertia::render('Dashboard', [
            'stats'           => $stats,
            'pendingRequests' => $pendingRequests,
            'allRequests'     => $allRequests,
            'users'           => $users,
        ]);
    }

    public function approve(int $id)
    {
        $leave = LeaveRequest::findOrFail($id);

        if ($leave->status !== 'pending') {
            return back()->withErrors(['message' => 'Hanya request pending yang bisa di-approve']);
        }

        $balance = $leave->user->leaveBalances()
            ->where('leave_type_id', $leave->leave_type_id)
            ->where('year', now()->year)
            ->first();

        if ($balance) {
            $balance->increment('used', $leave->total_days);
        }

        $leave->update([
            'status'       => 'approved',
            'responded_by' => auth()->id(),
            'responded_at' => now(),
            'admin_notes'  => request('admin_notes'),
        ]);

        return back();
    }

    public function reject(int $id)
    {
        $leave = LeaveRequest::findOrFail($id);

        if ($leave->status !== 'pending') {
            return back()->withErrors(['message' => 'Hanya request pending yang bisa di-reject']);
        }

        $leave->update([
            'status'       => 'rejected',
            'responded_by' => auth()->id(),
            'responded_at' => now(),
            'admin_notes'  => request('admin_notes'),
        ]);

        return back();
    }

    public function destroy(int $id)
    {
        $leave = LeaveRequest::findOrFail($id);

        // Only allow deleting requests with final status
        if (!in_array($leave->status, ['approved', 'rejected', 'cancelled'])) {
            return back()->withErrors(['message' => 'Hanya request dengan status final (approved, rejected, cancelled) yang bisa dihapus']);
        }

        // Soft delete with admin info
        $leave->update([
            'deleted_by' => auth()->id(),
        ]);

        $leave->delete(); // This will set deleted_at

        return back()->with('success', 'Request berhasil dihapus');
    }
}
