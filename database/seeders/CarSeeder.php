<?php

namespace Database\Seeders;

use App\Models\Car;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Database\Seeder;

class CarSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Car::factory()->count(5)->state(new Sequence(
            ['availability' => true],
            ['availability' => false],
        ))->create();
        // Car::factory()->available()->create();
        // Car::factory()->unavailable()->create();
    }
}
