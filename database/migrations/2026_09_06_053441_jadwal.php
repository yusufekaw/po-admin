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
        Schema::create('jadwal', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignUlid('trayek_id')->constrained('trayek')->onDelete('cascade');
            $table->foreignUlid('armada_id')->constrained('armada')->onDelete('cascade');
            $table->date('tanggal');
            $table->time('jam');
            $table->decimal('pemasukan', 12, 2)->default(0);
            $table->string('status')->default('terjadwal');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
        Schema::dropIfExists('jadwal');
    }
};
