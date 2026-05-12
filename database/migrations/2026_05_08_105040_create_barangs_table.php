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
        Schema::create('barangs', function (Blueprint $table) {
            $table->id();
            $table->string('barang_nama', 30);
            $table->decimal('barang_harga_beli', 12, 2)->nullable();
            $table->decimal('barang_harga_jual', 12, 2)->nullable();
            $table->string('barang_satuan', 10);
            $table->integer('barang_stok');
            $table->integer('barang_stok_minimum')->default(0);
            $table->string('barang_lokasi_simpan', 50)->nullable();
            $table->string('barang_berat_atau_ukuran', 20)->nullable();
            $table->text('barang_deskripsi')->nullable();
            $table->string('barang_gambar')->nullable();

            $table->foreignId('kategori_id')
                ->constrained('kategoris')
                ->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('barangs');
    }
};
