<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasColumn('products', 'satuan_isi')) {
            Schema::table('products', function (Blueprint $table) {
                $table->string('satuan_isi', 10)->default('ml')->after('isi_ml');
            });
        }

        // Otomatis deteksi produk yang satuannya gram berdasarkan nama/karakteristik
        try {
            DB::table('products')
                ->where('nama_produk', 'LIKE', '%gram%')
                ->orWhere('nama_produk', 'LIKE', '%pouch%')
                ->orWhere('nama_produk', 'LIKE', '%ball%')
                ->orWhere('nama_produk', 'LIKE', '%dos%')
                ->orWhere('nama_produk', 'LIKE', '%dus%')
                ->update(['satuan_isi' => 'gr']);
        } catch (\Throwable $e) {
            // Abaikan jika tabel kosong saat migrasi awal
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('products', 'satuan_isi')) {
            Schema::table('products', function (Blueprint $table) {
                $table->dropColumn('satuan_isi');
            });
        }
    }
};
