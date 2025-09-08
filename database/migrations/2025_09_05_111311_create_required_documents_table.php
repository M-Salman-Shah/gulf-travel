<?php
declare(strict_types = 1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('default_sections', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignId('service_type_id')->nullable()->constrained('service_types')->onDelete('restrict');
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
        Schema::create('dashboard_sections', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignId('service_type_id')->nullable()->constrained('service_types')->onDelete('restrict');
            $table->foreignId('traveler_id')->nullable()->constrained('travelers')->onDelete('restrict');
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
        Schema::create('required_documents', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignId('service_type_id')->nullable()->constrained('service_types')->onDelete('restrict');
            $table->foreignId('traveler_id')->nullable()->constrained('travelers')->onDelete('restrict');
            $table->foreignId('dashboard_section_id')->nullable()->constrained('dashboard_sections')->onDelete('restrict');
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->morphs('documentable');
            $table->string('file_path');
            $table->foreignId('required_document_id')->nullable()->constrained('required_documents')->onDelete('restrict');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documents');
        Schema::dropIfExists('required_documents');
        Schema::dropIfExists('dashboard_sections');
        Schema::dropIfExists('default_sections');
    }
};
