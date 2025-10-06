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
    Schema::create('pemesanans', function (Blueprint $table) {
    $table->id();
    $table->string('nama_pemesanan', 100);
    $table->string('nomor_identitas', 16); // ✅ Kolom baru 16 digit angka
    $table->string('jenis_kelamin');
    $table->string('tipe_kamar');
    $table->decimal('harga', 10, 2);
    $table->date('tanggal_pemesanan');
    $table->integer('durasi_penginapan');
    $table->boolean('termasuk_breakfast')->default(false);
    $table->decimal('total_biaya', 12, 2);
    $table->timestamps();
});

}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pemesanans');
    }
};
