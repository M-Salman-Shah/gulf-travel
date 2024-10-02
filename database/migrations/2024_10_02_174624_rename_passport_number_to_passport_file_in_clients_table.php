<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RenamePassportNumberToPassportFileInClientsTable extends Migration
{
    public function up()
    {
        Schema::table('clients', function (Blueprint $table) {
            // Add the new column with the same specifications
            $table->string('passport_file')->nullable()->after("passport");

            // Drop the old column
            $table->dropColumn('passport_number');
        });
    }

    public function down()
    {
        Schema::table('clients', function (Blueprint $table) {
            // Add the old column back
            $table->string('passport_number')->nullable()->after("passport");

            // Drop the new column
            $table->dropColumn('passport_file');
        });
    }
}
