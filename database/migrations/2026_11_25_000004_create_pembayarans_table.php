<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayarans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('penghuni_id')->constrained('penghunis')->restrictOnDelete();
            $table->unsignedTinyInteger('bulan');   // 1-12
            $table->unsignedSmallInteger('tahun');
            $table->unsignedInteger('jumlah');
            $table->enum('status', ['belum', 'lunas'])->default('belum');
            $table->date('tanggal_bayar')->nullable();
            $table->timestamps();

            // satu penghuni hanya boleh punya satu tagihan per bulan+tahun
            $table->unique(['penghuni_id', 'bulan', 'tahun']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayarans');
    }
};
