<?php

namespace Database\Seeders\Local\Base;

use App\Models\Administrate\Division;
use App\Models\Auth\Role;
use App\Models\Base\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $admin_role_id = Role::byCode('division_admin')->id;
        $worker_role_id = Role::byCode('division_worker')->id;

        Division::whereNot('name', 'ЦСВИ')->get()->each(function ($division) use ($admin_role_id, $worker_role_id) {
            $users = User::factory(5)->create();

            $users->each(function ($user, $index) use ($division, $admin_role_id, $worker_role_id) {
                $user->divisions()->attach($division->id, [
                    'role_id' => $index < 2 ? $admin_role_id : $worker_role_id,
                ]);
            });
        });
    }
}
