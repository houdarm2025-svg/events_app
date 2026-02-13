<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Event;
use App\Models\Participant;
use App\Models\Speaker;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@test.com',
            'role' => 'admin',
        ]);

        $users = User::factory(5)->create();

        $participants = Participant::factory(20)->create();
        $speakers = Speaker::factory(10)->create();

        Event::factory(3)->create()->each(function ($event) use ($participants, $speakers, $users, $admin) {
            $event->user_id = collect([$admin])->merge($users)->random()->id;
            $event->save();

            $event->participants()->attach($participants->random(rand(3, 7)));
            $event->speakers()->attach($speakers->random(rand(2, 5)));
        });
    }
}
