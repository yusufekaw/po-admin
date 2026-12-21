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
        Schema::create('ritase', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignUlid('jadwal_id')->constrained('jadwal')->onDelete('cascade');
            $table->integer('rit');
            $table->decimal('pemasukan', 12, 2)->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
        Schema::dropIfExists('ritase');
    }
};
