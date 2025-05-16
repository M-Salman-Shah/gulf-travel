<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use App\Models\User;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $superAdmin = Role::firstOrCreate(['name' => 'super_admin']);
        $providerAdmin = Role::firstOrCreate(['name' => 'provider_admin']);
        $providerStaff = Role::firstOrCreate(['name' => 'provider_staff']);

        $adminUser = User::where('email', 'admin@visaportal.com')->first();
        if ($adminUser && !$adminUser->hasRole('super_admin')) {
            $adminUser->assignRole($superAdmin);
        }
    }
}
