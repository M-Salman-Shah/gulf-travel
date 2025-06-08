<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('received_amounts', function (Blueprint $table) {
            $table->foreignId('service_provider_id')->nullable()->constrained('service_providers')->nullOnDelete();
        });
    }

    public function down()
    {
        Schema::table('received_amounts', function (Blueprint $table) {
            $table->dropForeign(['service_provider_id']);
            $table->dropColumn('service_provider_id');
        });
    }
}; 