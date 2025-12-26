<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_example(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
    }

    public function test_user_can_login_with_correct_credentials(): void
    {
        $user = User::factory()->create([
            'email' => 'testuser@barber.com',
            'password' => Hash::make('secret123')
        ]);

        $response = $this->post('/login', [
            'email' => 'testuser@barber.com',
            'password' => 'secret123'
        ]);

        $response->assertRedirect('/beranda');
        $this->assertAuthenticatedAs($user);
    }
}
