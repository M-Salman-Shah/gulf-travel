<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PaymentModesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table("payment_modes")->insert(
            [
                ['mode' => 'JazzCash'],
                ['mode' => 'EasyPaisa'],
                ['mode' => 'MCB'],
                ['mode' => 'NBP'],
                ['mode' => 'ABL']
            ]
        );
    }
}
