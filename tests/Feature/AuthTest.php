<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;

class AuthTest extends TestCase
{
    /**
     * A basic feature test example.
     *
     * @return void
     */

    use RefreshDatabase;

    public function test_user_can_register()
    {
        $response = $this->postJson('/api/register',[
            'name'=>'Ajinkya',
            'email'=>'test@test.com',
            'password'=>'password'
        ]);

        $response->assertStatus(201);
    }

    public function test_user_can_login()
    {
        $user = User::factory()->create([
            'password'=>bcrypt('password')
        ]);

        $response = $this->postJson('/api/login',[
            'email'=>$user->email,
            'password'=>'password'
        ]);

        $response->assertStatus(200)
                 ->assertJsonStructure(['token']);
    }
}
