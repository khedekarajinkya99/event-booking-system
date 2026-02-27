<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Event;
use App\Models\User;

class EventSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $organizers = User::where('role','organizer')->get();

        Event::factory()
            ->count(5)
            ->create()
            ->each(function($event) use ($organizers){
                $event->created_by =
                    $organizers->random()->id;
                $event->save();
            });
    }
}
