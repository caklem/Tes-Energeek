<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class UpdateSickLeaveQuota extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'leave:update-sick-quota {quota=6}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update sick leave quota to 6 days (default) for all leave types and balances';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $newQuota = (int) $this->argument('quota');

        $this->info('🔍 Checking current leave types...');

        // Show current leave types
        $leaveTypes = \App\Models\LeaveType::all();
        $this->table(
            ['ID', 'Name', 'Default Quota'],
            $leaveTypes->map(fn($type) => [$type->id, $type->name, $type->default_quota])->toArray()
        );

        // Find sick leave type (assuming name contains 'Sick' or 'Sakit')
        $sickLeave = \App\Models\LeaveType::where('name', 'like', '%Sick%')
            ->orWhere('name', 'like', '%Sakit%')
            ->first();

        if (!$sickLeave) {
            // Try ID 2 if name-based search fails
            $sickLeave = \App\Models\LeaveType::find(2);
        }

        if (!$sickLeave) {
            $this->error('❌ Sick leave type not found!');
            return 1;
        }

        $this->info("📋 Found sick leave: {$sickLeave->name} (ID: {$sickLeave->id})");
        $this->info("📊 Current quota: {$sickLeave->default_quota} days");

        if ($sickLeave->default_quota == $newQuota) {
            $this->info("✅ Quota is already {$newQuota} days. No changes needed.");
            return 0;
        }

        if ($this->confirm("🔄 Update sick leave quota to {$newQuota} days?", true)) {

            \Illuminate\Support\Facades\DB::beginTransaction();

            try {
                // Update leave type default quota
                $sickLeave->update(['default_quota' => $newQuota]);

                // Update existing leave balances
                $currentYear = now()->year;
                $updated = \App\Models\LeaveBalance::where('leave_type_id', $sickLeave->id)
                    ->where('year', $currentYear)
                    ->update(['total_quota' => $newQuota]);

                \Illuminate\Support\Facades\DB::commit();

                $this->info("✅ Successfully updated sick leave quota to {$newQuota} days");
                $this->info("📝 Updated {$updated} existing leave balances for year {$currentYear}");

                // Show updated balances
                $balances = \App\Models\LeaveBalance::with('user')
                    ->where('leave_type_id', $sickLeave->id)
                    ->where('year', $currentYear)
                    ->get();

                if ($balances->count() > 0) {
                    $this->info("\n📊 Current sick leave balances:");
                    $this->table(
                        ['User', 'Total Quota', 'Used', 'Remaining'],
                        $balances->map(fn($balance) => [
                            $balance->user->name ?? 'Unknown',
                            $balance->total_quota,
                            $balance->used,
                            ($balance->total_quota - $balance->used) // Calculate remaining
                        ])->toArray()
                    );
                }

            } catch (\Exception $e) {
                \Illuminate\Support\Facades\DB::rollback();
                $this->error("❌ Failed to update: {$e->getMessage()}");
                return 1;
            }
        } else {
            $this->info("⏹️ Update cancelled.");
            return 0;
        }

        return 0;
    }
}
