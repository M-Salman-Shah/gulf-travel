<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Role::create(['name' => 'developer']);
        $password = hash::make("faisalhashmi4772@gmail.com");
        $user = User::create(["name" => "Faisal", "email" => "faisalhashmi4772@gmail.com", "password" => $password]);
        $user->assignRole('developer');
    }
}
