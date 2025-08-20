<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            $table->dropForeign(['service_provider_id']);
            $table->dropColumn('service_provider_id');
        });
        Schema::table('companies', function (Blueprint $table) {
            $table->dropForeign(['service_provider_id']);
            $table->dropColumn('service_provider_id');
        });
        Schema::table('invoices', function (Blueprint $table) {
            $table->dropForeign(['service_provider_id']);
            $table->dropColumn('service_provider_id');
        });
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['service_provider_id']);
            $table->dropColumn('service_provider_id');
        });
        Schema::table('payments', function (Blueprint $table) {
            $table->dropForeign(['service_provider_id']);
            $table->dropColumn('service_provider_id');
        });
        Schema::table('partners', function (Blueprint $table) {
            $table->dropForeign(['service_provider_id']);
            $table->dropColumn('service_provider_id');
        });
        Schema::table('travel_agencies', function (Blueprint $table) {
            $table->dropForeign(['service_provider_id']);
            $table->dropColumn('service_provider_id');
        });
        Schema::table('roles', function (Blueprint $table) {
            $table->dropForeign(['service_provider_id']);
            $table->dropColumn('service_provider_id');
        });
        Schema::table('received_amounts', function (Blueprint $table) {
            $table->dropForeign(['service_provider_id']);
            $table->dropColumn('service_provider_id');
        });
        Schema::dropIfExists('service_types');
        Schema::dropIfExists('service_providers');
        Schema::create('travelers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('logo')->nullable();
            $table->string('signature')->nullable();
            $table->string('stamp')->nullable();
            $table->string('address');
            $table->string('contact_no');
            $table->string('website')->nullable();
            $table->timestamps();
        });
        Schema::table('clients', function (Blueprint $table) {
            $table->foreignId('traveler_id')->nullable()->after('id')->constrained('travelers')->onDelete('restrict');
        });
        Schema::table('companies', function (Blueprint $table) {
            $table->foreignId('traveler_id')->nullable()->after('id')->constrained('travelers')->onDelete('restrict');
        });
        Schema::table('invoices', function (Blueprint $table) {
            $table->foreignId('traveler_id')->nullable()->after('id')->constrained('travelers')->onDelete('restrict');
        });
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('traveler_id')->nullable()->after('id')->constrained('travelers')->onDelete('restrict');
        });
        Schema::table('payments', function (Blueprint $table) {
            $table->foreignId('traveler_id')->nullable()->after('id')->constrained('travelers')->onDelete('restrict');
        });
        Schema::table('partners', function (Blueprint $table) {
            $table->foreignId('traveler_id')->nullable()->after('id')->constrained('travelers')->onDelete('restrict');
        });
        Schema::table('travel_agencies', function (Blueprint $table) {
            $table->foreignId('traveler_id')->nullable()->after('id')->constrained('travelers')->onDelete('restrict');
        });
        Schema::table('roles', function (Blueprint $table) {
            $table->foreignId('traveler_id')->nullable()->after('id')->constrained('travelers')->onDelete('restrict');
        });
        Schema::table('received_amounts', function (Blueprint $table) {
            $table->foreignId('traveler_id')->nullable()->after('id')->constrained('travelers')->onDelete('restrict');
        });
        Schema::create('traveler_types', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignId('traveler_id')->nullable()->constrained('travelers')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            $table->dropForeign(['service_provider_id']);
            $table->dropColumn('traveler_id');
        });
        Schema::table('companies', function (Blueprint $table) {
            $table->dropForeign(['service_provider_id']);
            $table->dropColumn('traveler_id');
        });
        Schema::table('invoices', function (Blueprint $table) {
            $table->dropForeign(['service_provider_id']);
            $table->dropColumn('traveler_id');
        });
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['service_provider_id']);
            $table->dropColumn('traveler_id');
        });
        Schema::table('payments', function (Blueprint $table) {
            $table->dropForeign(['service_provider_id']);
            $table->dropColumn('traveler_id');
        });
        Schema::table('partners', function (Blueprint $table) {
            $table->dropForeign(['service_provider_id']);
            $table->dropColumn('traveler_id');
        });
        Schema::table('travel_agencies', function (Blueprint $table) {
            $table->dropForeign(['service_provider_id']);
            $table->dropColumn('traveler_id');
        });
        Schema::table('roles', function (Blueprint $table) {
            $table->dropForeign(['service_provider_id']);
            $table->dropColumn('traveler_id');
        });
        Schema::table('received_amounts', function (Blueprint $table) {
            $table->dropForeign(['service_provider_id']);
            $table->dropColumn('traveler_id');
        });
        Schema::dropIfExists('service_types');
        Schema::dropIfExists('travelers');
    }
};
