<?php

namespace Database\Seeders\Prod\Base;

use App\Models\Administrate\Division;
use App\Models\Auth\Role;
use App\Models\Base\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SuperUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $superuser = User::firstOrCreate([
            'first_name' => 'root',
            'last_name' => null,
            'middle_name' => null,
            'full_name' => 'root',
            'email' => 'root@root.root',
            'password_expired' => false,
        ], [
            'password' => Hash::make('root'),
            'email_verified_at' => now(),
        ]);

        $superuser->divisions()->attach(
            Division::where('name', 'ЦСВИ')->value('id'),
            [
                'role_id' => Role::byCode('admin')->id
            ]
        );
    }
}
