<?php
declare(strict_types = 1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        //  Create pivot table
        Schema::create('dashboard_section_service_type', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dashboard_section_id')->constrained()->cascadeOnDelete();
            $table->foreignId('service_type_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['dashboard_section_id', 'service_type_id'], 'ds_section_service_type_unique');
        });
        // TODO: remove following after 30-09-2025
        Schema::table('dashboard_sections', function (Blueprint $table) {
            $table->dropForeign(['service_type_id']); // drop foreign key
            $table->dropColumn('service_type_id');    // drop column
        });
        Schema::table('required_documents', function (Blueprint $table) {
            $table->dropForeign(['service_type_id']); // drop foreign key
            $table->dropColumn('service_type_id');    // drop column
        });
        Schema::table('default_sections', function (Blueprint $table) {
            $table->dropForeign(['service_type_id']); // drop foreign key
            $table->dropColumn('service_type_id');    // drop column
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dashboard_section_service_type');
    }
};
