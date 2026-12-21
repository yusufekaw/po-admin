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
        //
        Schema::create('rute', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignUlid('trayek_id')->constrained('trayek')->onDelete('cascade');
            $table->string('lokasi');
            $table->integer('no_urut');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
        Schema::dropIfExists('rute');
    }
};
