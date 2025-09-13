<?php
declare(strict_types = 1);
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

/**
 * Class AdminUserSeeder
 *
 * @package   Database\Seeders
 *
 * @author    Faisal Shah <faisalshah4004@gmail.com>
 *
 * @copyright 2025 CodeFlexTech.com
 * @version   1.0
 */
class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@visaportal.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('admin'),
                'email_verified_at' => now(),
            ]
        );
    }
}
