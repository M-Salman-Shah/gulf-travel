<?php
declare(strict_types = 1);
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Class DefaultSectionSeeder
 *
 * @package   Database\Seeders
 *
 * @author    Faisal Shah <faisalshah4004@gmail.com>
 *
 * @copyright 2025 CodeFlexTech.com
 * @version   1.0
 */
class DefaultSectionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('default_sections')->insert([
                                                  ['name' => 'Overview', 'service_type_id' => 1, 'created_at' => now(), 'updated_at' => now()],
                                                  ['name' => 'Required Documents', 'service_type_id' => 1, 'created_at' => now(), 'updated_at' => now()],
                                                  ['name' => 'Status Overview (pending)', 'service_type_id' => 1, 'created_at' => now(), 'updated_at' => now()],
                                                  ['name' => 'Overview', 'service_type_id' => 2, 'created_at' => now(), 'updated_at' => now()],
                                                  ['name' => 'Required Documents', 'service_type_id' => 2, 'created_at' => now(), 'updated_at' => now()],
                                                  ['name' => 'Status Overview (pending)', 'service_type_id' => 2, 'created_at' => now(), 'updated_at' => now()],
                                                  ['name' => 'Overview', 'service_type_id' => 3, 'created_at' => now(), 'updated_at' => now()],
                                                  ['name' => 'Required Documents', 'service_type_id' => 3, 'created_at' => now(), 'updated_at' => now()],
                                                  ['name' => 'Status Overview (pending)', 'service_type_id' => 3, 'created_at' => now(), 'updated_at' => now()],
                                                  ['name' => 'Overview', 'service_type_id' => 4, 'created_at' => now(), 'updated_at' => now()],
                                                  ['name' => 'Required Documents', 'service_type_id' => 4, 'created_at' => now(), 'updated_at' => now()],
                                                  ['name' => 'Status Overview (pending)', 'service_type_id' => 4, 'created_at' => now(), 'updated_at' => now()],
                                              ]);
    }
}
