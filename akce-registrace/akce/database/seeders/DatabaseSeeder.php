<?php

namespace Database\Seeders;

use App\Models\Event;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Event::factory(8)->create();
        Event::factory(2)->create(['published' => false]);
        Event::factory()->create(['starts_at' => now()->subWeek()]);
    }
}
