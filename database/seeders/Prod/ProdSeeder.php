<?php

namespace Database\Seeders\Prod;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProdSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call(Auth\RoleSeeder::class);

        $this->call(Administrate\CitySeeder::class);
        $this->call(Administrate\DivisionSeeder::class);

        $this->call(Base\SuperUserSeeder::class);
    }
}
