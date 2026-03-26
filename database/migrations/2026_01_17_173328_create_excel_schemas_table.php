<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('excel_schemas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('csv_upload_id')
                  ->constrained('csv_uploads')
                  ->onDelete('cascade');
            $table->unsignedInteger('ser_no')->nullable();
            $table->string('id_number')->nullable();
            $table->string('name')->nullable();
            $table->text('address')->nullable();
            $table->string('district')->nullable();
            $table->string('dnd')->nullable();
            $table->string('gnd')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('excel_schemas');
    }
};