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
class DefaultSectionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $sections = [
            [
                'name' => 'Required Documents',
                'sort_order' => 1,
                'documents' => [
                    ['name' => 'Passport', 'sort_order' => 1],
                    ['name' => 'ID Card', 'sort_order' => 2],
                    ['name' => 'Images', 'sort_order' => 3],
                    ['name' => 'Tour Visas / Cancellation papers', 'sort_order' => 4],
                ],
            ],
            [
                'name' => 'Pending Documents',
                'sort_order' => 2,
                'documents' => [
                    ['name' => 'MOL (MB)', 'sort_order' => 1],
                    ['name' => 'Offer letter (ST)', 'sort_order' => 2],
                    ['name' => 'Labour Cards', 'sort_order' => 3],
                    ['name' => 'Visas', 'sort_order' => 4],
                    ['name' => 'Change Status', 'sort_order' => 5],
                    ['name' => 'Medical', 'sort_order' => 6],
                    ['name' => 'Emirates Ids', 'sort_order' => 7],
                    ['name' => 'Visa Stamping', 'sort_order' => 8],
                    ['name' => 'Degrees', 'sort_order' => 9],
                ],
            ],
        ];

        foreach ($sections as $section) {
            DB::table('default_sections')->updateOrInsert(
                ['name' => $section['name']],
                [
                    'sort_order' => $section['sort_order'],
                    'documents'  => json_encode($section['documents']),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}
