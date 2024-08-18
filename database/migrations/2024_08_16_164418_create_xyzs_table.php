<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateXyzsTable extends Migration
{
    public function up()
    {
        Schema::create('xyzs', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_active')->default(false);
            $table->text('description');
            $table->json('json_data')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('xyzs');
    }
}
