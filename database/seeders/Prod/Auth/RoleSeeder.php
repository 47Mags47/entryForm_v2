<?php

namespace Database\Seeders\Prod\Auth;

use App\Models\Auth\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        Role::create(['code' => 'admin',             'name' => 'Администратор']);
        Role::create(['code' => 'division_admin',    'name' => 'Администратор организации']);
        Role::create(['code' => 'division_worker',   'name' => 'Сотрудник организации']);
    }
}
