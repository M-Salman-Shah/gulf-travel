<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class defaultDocumentsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('defaultDocuments')->insert([
            // Client documents
            ['title' => 'Passport', 'type' => 'client'],
            ['title' => 'ID Card', 'type' => 'client'],
            ['title' => 'Images', 'type' => 'client'],
            ['title' => 'tour visas / Cancellation papers', 'type' => 'client'],
            ['title' => 'Status Overview (pending)', 'type' => 'client'],
            ['title' => 'MainLand', 'type' => 'client'],
            ['title' => 'MOL (MB)', 'type' => 'client'],
            ['title' => 'Offer letter ( ST )', 'type' => 'client'],
            ['title' => 'Labour Cards', 'type' => 'client'],
            ['title' => 'Visas', 'type' => 'client'],
            ['title' => 'Change status', 'type' => 'client'],
            ['title' => 'Medical', 'type' => 'client'],
            ['title' => 'Emirates IDs', 'type' => 'client'],
            ['title' => 'Visa Stamping', 'type' => 'client'],
            ['title' => 'Degrees', 'type' => 'client'],

            // Company documents
            ['title' => 'License', 'type' => 'company'],
            ['title' => 'Establishment Card', 'type' => 'company'],
            ['title' => 'EJARI', 'type' => 'company'],
            ['title' => 'MEMORANDUM', 'type' => 'company'],
            ['title' => 'LOCAL PASSPORT', 'type' => 'company'],
            ['title' => 'LOCAL ID', 'type' => 'company'],
            ['title' => 'PARTNER PASSPORT', 'type' => 'company'],
            ['title' => 'PARTNER ID', 'type' => 'company'],
            ['title' => 'PARTNER PASSPORT 2', 'type' => 'company'],
            ['title' => 'PARTNER ID 2', 'type' => 'company'],
        ]);
    }
}
