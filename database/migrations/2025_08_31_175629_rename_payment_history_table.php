<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::rename('paymentHistory', 'payment_histories');
    }

    public function down(): void
    {
        Schema::rename('payment_histories', 'paymentHistory');
    }
};
