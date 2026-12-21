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
        Schema::create('setor', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignUlid('jadwal_id')->constrained('jadwal')->onDelete('cascade');
            $table->foreignUlid('penerima')->constrained('sdm')->onDelete('cascade'); // Admin penerima setoran
            $table->date('tanggal');
            $table->decimal('pemasukan', 12, 2)->default(0); // Total pemasukan dari tiket/ritase
            $table->decimal('pengeluaran', 12, 2)->default(0); // Total operasional jalan
            $table->decimal('total', 12, 2)->default(0); // Bersih (pemasukan - pengeluaran)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
        Schema::dropIfExists('setor');
    }
};
