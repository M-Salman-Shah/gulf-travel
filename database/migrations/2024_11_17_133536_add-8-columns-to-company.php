<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->string('EJARI')->nullable();
            $table->string('MEMORANDUM')->nullable();
            $table->string('Local_Passport')->nullable();
            $table->string('Local_ID')->nullable();
            $table->string('Partner_Passport')->nullable();
            $table->string('Partner_ID')->nullable();
            $table->string('Partner_Passport_2')->nullable();
            $table->string('Partner_ID_2')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->dropColumn('EJARI');
            $table->dropColumn('MEMORANDUM');
            $table->dropColumn('Local_Passport');
            $table->dropColumn('Local_ID');
            $table->dropColumn('Partner_Passport');
            $table->dropColumn('Partner_ID');
            $table->dropColumn('Partner_Passport_2');
            $table->dropColumn('Partner_ID_2');
        });
    }
};
