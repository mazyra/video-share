<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Video;

class Videoseeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Video::factory()->create(['name' => 'Best Video']);

        Video::factory()->count(15)->create();
    }
}
