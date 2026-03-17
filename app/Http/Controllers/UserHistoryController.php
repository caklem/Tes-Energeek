<?php

namespace App\Http\Controllers;

use App\Models\LeaveRequest;
use Illuminate\Http\Request;
use Inertia\Inertia;

class UserHistoryController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Get all user's leave requests with relationships
        $requests = LeaveRequest::where('user_id', $user->id)
            ->with(['leaveType:id,name', 'respondedBy:id,name'])
            ->latest()
            ->get()
            ->map(function ($request) {
                return [
                    'id' => $request->id,
                    'type' => $request->leaveType->name,
                    'start_date' => $request->start_date->format('d/m/Y'),
                    'end_date' => $request->end_date->format('d/m/Y'),
                    'date_range' => $request->start_date->format('d M Y') . ' - ' . $request->end_date->format('d M Y'),
                    'total_days' => $request->total_days,
                    'reason' => $request->reason,
                    'status' => $request->status,
                    'admin_notes' => $request->admin_notes ?? '-',
                    'responded_by' => $request->respondedBy?->name ?? '-',
                    'responded_at' => $request->responded_at?->format('d/m/Y H:i') ?? '-',
                    'created_at' => $request->created_at->format('d/m/Y H:i'),
                    'can_cancel' => $request->status === 'pending',
                    'can_delete' => in_array($request->status, ['rejected', 'cancelled']),
                ];
            });

        return Inertia::render('UserHistory', [
            'requests' => $requests,
        ]);
    }

    public function cancel(int $id)
    {
        $request = LeaveRequest::findOrFail($id);

        // Verify ownership
        if ($request->user_id !== auth()->id()) {
            return back()->withErrors(['message' => 'Unauthorized']);
        }

        // Only pending requests can be cancelled
        if ($request->status !== 'pending') {
            return back()->withErrors(['message' => 'Hanya request pending yang bisa di-cancel']);
        }

        $request->update([
            'status' => 'cancelled',
            'admin_notes' => 'Dibatalkan oleh user',
        ]);

        return back()->with('success', 'Request berhasil dibatalkan');
    }

    public function destroy(int $id)
    {
        $request = LeaveRequest::findOrFail($id);

        // Verify ownership
        if ($request->user_id !== auth()->id()) {
            return back()->withErrors(['message' => 'Unauthorized']);
        }

        // Only rejected or cancelled requests can be deleted
        if (!in_array($request->status, ['rejected', 'cancelled'])) {
            return back()->withErrors(['message' => 'Hanya request rejected atau cancelled yang bisa dihapus']);
        }

        $request->delete();

        return back()->with('success', 'Request berhasil dihapus');
    }
}
