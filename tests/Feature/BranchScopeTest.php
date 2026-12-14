<?php

namespace Tests\Feature;

use App\Models\Branch;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BranchScopeTest extends TestCase
{
    use RefreshDatabase;

    public function test_kasir_cannot_switch_to_unassigned_branch(): void
    {
        $this->seed();

        $kasirBjm = User::where('email', 'kasir.bjm@laundry.test')->firstOrFail();
        $smd = Branch::where('code', 'SMD')->firstOrFail();

        $response = $this->actingAs($kasirBjm)
            ->post('/branch/switch', ['branch_id' => $smd->id]);

        $response->assertForbidden();
    }

    public function test_owner_can_switch_branch(): void
    {
        $this->seed();

        $owner = User::where('email', 'owner@laundry.test')->firstOrFail();
        $smd = Branch::where('code', 'SMD')->firstOrFail();

        $response = $this->actingAs($owner)
            ->post('/branch/switch', ['branch_id' => $smd->id]);

        $response->assertRedirect();
        $this->assertSame($smd->id, session('active_branch_id'));
    }

    public function test_kasir_cannot_open_other_branch_order_url(): void
    {
        $this->seed();

        // Kasir BJM dipaksa sesi cabang SMD tidak diizinkan; middleware
        // SetActiveBranch mengembalikannya ke cabang miliknya sendiri.
        $kasirBjm = User::where('email', 'kasir.bjm@laundry.test')->firstOrFail();
        $smd = Branch::where('code', 'SMD')->firstOrFail();

        $response = $this->actingAs($kasirBjm);
        session(['active_branch_id' => $smd->id]);

        $response = $this->get('/orders');

        $response->assertOk();
        $this->assertSame(
            $kasirBjm->branches()->wherePivot('is_default', true)->first()->id,
            session('active_branch_id')
        );
    }

    public function test_kasir_can_open_assigned_branch_order_url(): void
    {
        $this->seed();

        $kasirBjm = User::where('email', 'kasir.bjm@laundry.test')->firstOrFail();

        $response = $this->actingAs($kasirBjm)
            ->get('/orders');

        $response->assertOk();
    }

    public function test_inactive_user_cannot_login(): void
    {
        $this->seed();

        $kasir = User::where('email', 'kasir.bjm@laundry.test')->firstOrFail();
        $kasir->update(['is_active' => false]);

        $response = $this->post('/login', [
            'email' => 'kasir.bjm@laundry.test',
            'password' => 'password',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }
}
