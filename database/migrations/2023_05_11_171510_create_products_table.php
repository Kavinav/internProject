<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('csv_uploads', function (Blueprint $table) {
            $table->id();
            $table->string('csv_name');     // name of CSV file
            $table->integer('row_count');   // number of rows in CSV
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('csv_uploads');
    }
};