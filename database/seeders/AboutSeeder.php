<?php

namespace Database\Seeders;

use App\Models\About;
use App\Models\Home;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AboutSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        About::factory(50)->recycle([
            Home::all()
        ])->create();
    }
}
