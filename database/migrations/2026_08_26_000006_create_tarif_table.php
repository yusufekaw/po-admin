<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tarif', function (Blueprint $table) {
            $table->id();
            $table->foreignId('trayek_id')->constrained('trayek')->cascadeOnDelete();
            $table->foreignId('rute_asal_id')->constrained('rute')->cascadeOnDelete();
            $table->foreignId('rute_tujuan_id')->constrained('rute')->cascadeOnDelete();
            $table->decimal('harga', 12, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tarif');
    }
};
