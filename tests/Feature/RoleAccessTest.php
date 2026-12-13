<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;
    public function test_buyer_cannot_open_admin_dashboard(): void
    {
        $buyer = User::create(['name'=>'Buyer','email'=>'buyer@test.local','password'=>'password','role'=>'buyer']);
        $this->actingAs($buyer)->get('/admin/dashboard')->assertForbidden();
    }
    public function test_admin_can_open_admin_dashboard(): void
    {
        $admin = User::create(['name'=>'Admin','email'=>'admin@test.local','password'=>'password','role'=>'admin']);
        $this->actingAs($admin)->get('/admin/dashboard')->assertOk();
    }
}
