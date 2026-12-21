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
        Schema::create('kru', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignUlid('jadwal_id')->constrained('jadwal')->onDelete('cascade');
            $table->foreignUlid('sdm_id')->constrained('sdm')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
        Schema::dropIfExists('kru');
    }
};
