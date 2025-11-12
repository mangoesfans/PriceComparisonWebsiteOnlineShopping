<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ProfileUpdateTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function user_can_update_name()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->put('/MyAccount/updateProfile', [
                'name' => 'John',
                'email' => $user->email
            ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'John'
        ]);
    }

    #[Test]
    public function user_can_update_phone()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->put('/MyAccount/updateProfile', [
                'name' => $user->name,
                'email' => $user->email,
                'phone' => '+60123456789'
            ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'phone' => '+60123456789'
        ]);
    }
}