<?php
declare(strict_types = 1);
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Class ServiceTypeSeeder
 *
 * @package   Database\Seeders
 *
 * @author    Faisal Shah <faisalshah4004@gmail.com>
 *
 * @copyright 2025 CodeFlexTech.com
 * @version   1.0
 */
class ServiceTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('service_types')->insert([
                                               ['id' => 1, 'name' => 'Freelance Mainland Visa'],
                                               ['id' => 2, 'name' => 'Freelance Freezone Visa'],
                                               ['id' => 3, 'name' => 'Visit Visa'],
                                               ['id' => 4, 'name' => 'Ticket'],
                                           ]);
    }
}
