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
        Schema::create('tarif', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignUlid('trayek_id')->constrained('trayek')->onDelete('cascade');
            $table->foreignUlid('asal')->constrained('rute')->onDelete('cascade');
            $table->foreignUlid('tujuan')->constrained('rute')->onDelete('cascade');
            $table->decimal('harga', 12, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
        Schema::dropIfExists('tarif');
    }
};
