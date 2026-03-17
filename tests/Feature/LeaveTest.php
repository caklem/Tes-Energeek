<?php

namespace Tests\Feature;

use App\Models\LeaveType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LeaveTest extends TestCase
{
    use RefreshDatabase;

    public function test_example(): void
    {
        $response = $this->withoutVite()->get('/');

        $response->assertStatus(200);
    }

    public function test_user_can_create_leave()
    {
        // LeaveType harus dibuat SEBELUM user agar booted() bisa buat LeaveBalance
        LeaveType::create(['name' => 'annual', 'default_quota' => 12]);

        $user = User::factory()->create();

        $token = $user->createToken('test')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/leave-request', [
                'leave_type_id' => 1,
                'start_date'    => '2026-04-01',
                'end_date'      => '2026-04-03',
                'reason'        => 'Test cuti'
            ]);

        $response->assertStatus(200)
                 ->assertJsonFragment(['message' => 'Leave request berhasil dibuat']);
    }
}
