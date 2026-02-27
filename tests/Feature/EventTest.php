<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;

class EventTest extends TestCase
{
    /**
     * A basic feature test example.
     *
     * @return void
     */

    use RefreshDatabase;

    public function test_organizer_can_create_event()
    {
        $user = User::factory()
            ->create(['role'=>'organizer']);

        $token = $user->createToken('api')->plainTextToken;

        $response = $this->withHeader(
            'Authorization',
            "Bearer $token"
        )->postJson('/api/events',[
            'title'=>'Music Show',
            'description'=>'Live',
            'date'=>now(),
            'location'=>'Mumbai'
        ]);

        $response->assertStatus(201);
    }

    public function test_guest_cannot_create_event()
    {
        $response = $this->postJson('/api/events');

        $response->assertStatus(401);
    }
}
