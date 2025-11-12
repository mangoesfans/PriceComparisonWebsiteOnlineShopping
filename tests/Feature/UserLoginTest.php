<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Illuminate\Foundation\Testing\DatabaseMigrations;

class UserLoginTest extends TestCase
{
    use RefreshDatabase;

    /** UT05: Successful Login */
    public function test_user_can_login_successfully()
    {
        $user = User::factory()->create([
            'email' => 'john@gmail.com',
            'password' => bcrypt('123456789')
        ]);

        $response = $this->post('/login', [
            'email' => 'john@gmail.com',
            'password' => '123456789'
        ]);

        $response->assertRedirect('/home');
        $this->assertAuthenticatedAs($user);
    }

    /** UT06: Incorrect Password */
    public function test_login_fails_with_incorrect_password()
    {
        $user = User::factory()->create([
            'email' => 'john@gmail.com',
            'password' => bcrypt('123456789')
        ]);

        $response = $this->post('/login', [
            'email' => 'john@gmail.com',
            'password' => '123456777' // Wrong password
        ]);

        $response->assertSessionHasErrors();
        $this->assertGuest();
    }

    /** UT07: Non-Existent Email */
    public function test_login_fails_with_nonexistent_email()
    {
        $response = $this->post('/login', [
            'email' => 'nonexistent@gmail.com',
            'password' => '123456789'
        ]);

        $response->assertSessionHasErrors();
        $this->assertGuest();
    }

    /** UT08: Empty Credentials */
    public function test_login_fails_with_empty_credentials()
    {
        $response = $this->post('/login', [
            'email' => '',
            'password' => ''
        ]);

        $response->assertSessionHasErrors(['email', 'password']);
    }
}