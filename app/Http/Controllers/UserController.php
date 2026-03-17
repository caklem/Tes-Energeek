<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\LeaveType;
use App\Models\LeaveBalance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Inertia\Inertia;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function index()
    {
        // Get all users with their leave balances
        $users = User::with('leaveBalances.leaveType')->get()->map(function ($user) {
            // Get Annual Leave balance (assuming ID 1 for Annual Leave)
            $annualLeave = $user->leaveBalances->where('leave_type_id', 1)->where('year', now()->year)->first();
            $sickLeave = $user->leaveBalances->where('leave_type_id', 2)->where('year', now()->year)->first();

            return [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'created_at' => $user->created_at->format('d M Y'),
                'annual_leave' => $annualLeave ? ($annualLeave->total_quota - $annualLeave->used) . ' dari ' . $annualLeave->total_quota . ' hari' : '0 dari 0 hari',
                'sick_leave' => $sickLeave ? ($sickLeave->total_quota - $sickLeave->used) . ' dari ' . $sickLeave->total_quota . ' hari' : '0 dari 0 hari',
            ];
        });

        $totalUsers = User::count();
        $availableSlots = 2 - $totalUsers; // Maximum 2 users

        $stats = [
            'total_users' => $totalUsers,
            'available_slots' => $availableSlots,
            'slot_status' => $availableSlots > 0 ? 'Slot Tersedia' : 'Kuota Penuh',
        ];

        return Inertia::render('UserManagement', [
            'users' => $users,
            'stats' => $stats,
        ]);
    }

    public function store(Request $request)
    {
        // Check maximum limit
        if (User::count() >= 2) {
            return back()->withErrors(['message' => 'Maksimal 2 user saja yang diizinkan']);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => ['required', 'string', Password::min(8)->letters()->numbers()],
        ]);

        try {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'email_verified_at' => now(),
            ]);

            // Leave balances will be automatically created by the User model's booted() method

            return back()->with('success', 'User berhasil ditambahkan dengan leave balance otomatis');

        } catch (\Exception $e) {
            return back()->withErrors(['message' => 'Gagal membuat user: ' . $e->getMessage()]);
        }
    }

    public function updatePassword(Request $request, User $user)
    {
        $request->validate([
            'password' => ['required', 'string', Password::min(8)->letters()->numbers(), 'confirmed'],
        ]);

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Password berhasil diperbarui');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->withErrors(['message' => 'Tidak dapat menghapus akun sendiri']);
        }

        if (User::count() <= 1) {
            return back()->withErrors(['message' => 'Minimal harus ada 1 user']);
        }

        DB::beginTransaction();

        try {
            // Handle foreign key references in leave_requests table

            // 1. Set responded_by to NULL for requests this user responded to
            DB::table('leave_requests')
                ->where('responded_by', $user->id)
                ->update(['responded_by' => null]);

            // 2. Set deleted_by to NULL for requests this user soft deleted
            DB::table('leave_requests')
                ->where('deleted_by', $user->id)
                ->update(['deleted_by' => null]);

            // 3. Delete leave requests where this user is the requester
            $user->leaveRequests()->forceDelete(); // Force delete to bypass soft deletes

            // Delete leave balances
            $user->leaveBalances()->delete();

            // Now delete the user
            $user->delete();

            DB::commit();

            return back()->with('success', 'User dan semua data terkait berhasil dihapus');

        } catch (\Exception $e) {
            DB::rollback();
            return back()->withErrors(['message' => 'Gagal menghapus user: ' . $e->getMessage()]);
        }
    }
}