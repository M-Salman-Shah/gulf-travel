<?php
declare(strict_types = 1);
namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * Class DatabaseSeeder
 *
 * @package   Database\Seeders
 *
 * @author    Faisal Shah <faisalshah4004@gmail.com>
 *
 * @copyright 2025 CodeFlexTech.com
 * @version   1.0
 */
class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
                        AdminUserSeeder::class,
                        RoleSeeder::class,
                        DefaultSectionsSeeder::class,
                        ServiceTypeSeeder::class
                    ]);
    }
}
