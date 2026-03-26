<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
    {
        Schema::table('csv_uploads', function (Blueprint $table) {
            $table->string('file_path')->nullable()->after('row_count');
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('csv_uploads', function (Blueprint $table) {
            //
        });
    }
};
