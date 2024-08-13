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
        Schema::create('clients', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('gender',['male','female','other'])->nullable();
            $table->date('dob')->nullable();
            $table->string('father_name')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('passport')->nullable();
            $table->string('passport_number')->nullable();
            $table->string('passport_type')->nullable();
            $table->unsignedBigInteger('company_id')->nullable();
            $table->foreign("company_id")->references("id")
                ->on("companies")->onDelete("cascade");
            $table->string('nationality')->nullable();
            $table->string('id_card')->nullable();
            $table->string('id_card_file')->nullable();
            $table->string('image')->nullable();
            $table->string('tour_visa')->nullable();
            $table->string('resident_visa')->nullable();
            $table->float('total_payment')->nullable();
            $table->integer('paid')->nullable();
            $table->string('md')->nullable();
            $table->string('st')->nullable();
            $table->string('labour_card')->nullable();
            $table->string('medical_id')->nullable();
            $table->string('emirates_id')->nullable();
            $table->string('degree')->nullable();
            $table->string('visa_stamping')->nullable();
            $table->date('md_date')->nullable();
            $table->date('passport_date')->nullable();
            $table->date('st_date')->nullable();
            $table->date('labour_card_date')->nullable();
            $table->date('tour_visa_date')->nullable();
            $table->date('resident_visa_date')->nullable();
            $table->date('medical_id_date')->nullable();
            $table->date('emirates_id_date')->nullable();
            $table->date('degree_date')->nullable();
            $table->date('visa_stamping_date')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clients');
    }
};
