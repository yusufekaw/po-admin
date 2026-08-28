<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sdm', function (Blueprint $table) {
            $table->dropColumn(['divisi', 'jabatan']);
            $table->foreignId('jabatan_id')->nullable()->after('nama')->constrained('jabatan')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('sdm', function (Blueprint $table) {
            $table->dropForeign(['jabatan_id']);
            $table->dropColumn(['jabatan_id']);
            $table->string('divisi')->nullable();
            $table->string('jabatan')->nullable();
        });
    }
};
