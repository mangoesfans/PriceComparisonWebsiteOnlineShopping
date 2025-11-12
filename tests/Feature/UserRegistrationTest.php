<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Illuminate\Foundation\Testing\DatabaseMigrations;

class UserRegistrationTest extends TestCase
{
    use RefreshDatabase;

    /** UT01: Successful User Registration */
    public function test_user_can_register_successfully()
    {
        $response = $this->post('/register', [
            'username' => 'John',
            'name' => 'John',
            'email' => 'john@gmail.com',
            'password' => '123456789',
            'password_confirmation' => '123456789'
        ]);

        $response->assertRedirect('/login');
        $this->assertDatabaseHas('users', [
            'email' => 'john@gmail.com'
        ]);
    }

    /** UT02: Invalid Email Format */
    public function test_registration_fails_with_invalid_email()
    {
        $response = $this->post('/register', [
            'username' => 'John',
            'name' => 'John',
            'email' => 'johngmail.com', // Invalid email
            'password' => '123456789',
            'password_confirmation' => '123456789'
        ]);

        $response->assertSessionHasErrors(['email']);
        $this->assertDatabaseMissing('users', [
            'name' => 'John'
        ]);
    }

    /** UT03: Duplicate Email */
    public function test_registration_fails_with_duplicate_email()
    {
        // Create user first
        $user = \App\Models\User::factory()->create([
            'email' => 'john@gmail.com'
        ]);

        $response = $this->post('/register', [
            'username' => 'John',
            'name' => 'John',
            'email' => 'john@gmail.com', // Duplicate email
            'password' => '123456789',
            'password_confirmation' => '123456789'
        ]);

        $response->assertSessionHasErrors(['email']);
    }

    /** UT04: Mismatched Password Confirmation */
    public function test_registration_fails_with_password_mismatch()
    {
        $response = $this->post('/register', [
            'username' => 'John',
            'name' => 'John',
            'email' => 'john@gmail.com',
            'password' => '123456777',
            'password_confirmation' => '123456789' // Mismatch
        ]);

        $response->assertSessionHasErrors(['password']);
    }
}