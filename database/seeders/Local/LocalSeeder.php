<?php

namespace Database\Seeders\Local;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LocalSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call(Administrate\CitySeeder::class);
        $this->call(Administrate\DivisionSeeder::class);

        $this->call(Base\UserSeeder::class);
    }
}
