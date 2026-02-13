<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;
use App\Models\Participant;
use App\Models\Speaker;
use App\Models\Event;

class EventFactory extends Factory
{
    protected $model = Event::class;

    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(3),
            'description' => $this->faker->paragraph(),
            'date' => $this->faker->dateTimeBetween('now', '+1 year'),
            'location' => $this->faker->city(),
            'user_id' => User::factory(), 
        ];
    }


    public function configure()
    {
        return $this->afterCreating(function (Event $event) {
            $participants = Participant::all();
            if ($participants->count() > 0) {
                $event->participants()->attach($participants->random(rand(3, 7)));
            }

            $speakers = Speaker::all();
            if ($speakers->count() > 0) {
                $event->speakers()->attach($speakers->random(rand(2, 5)));
            }
        });
    }
}
