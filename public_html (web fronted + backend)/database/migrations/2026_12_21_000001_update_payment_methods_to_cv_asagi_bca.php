<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('payment_methods')) {
            return;
        }

        $exists = DB::table('payment_methods')->where('code', 'transfer')->exists();
        if (!$exists) {
            return;
        }

        DB::table('payment_methods')
            ->where('code', 'transfer')
            ->update([
                'name' => 'Transfer Bank (BCA)',
                'description' => 'Transfer resmi ke BCA a.n. CV Asagi Raih Gemilang (Distributor Resmi My Wowin)',
                'config' => json_encode([
                    'bank_accounts' => [
                        [
                            'id' => 'bca-asagi-1',
                            'bank_name' => 'Bank BCA',
                            'account_number' => '3240831936',
                            'account_holder' => 'ASAGI RAIH GEMILANG CV',
                            'is_active' => true,
                        ],
                    ],
                ]),
                'updated_at' => now(),
            ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (!Schema::hasTable('payment_methods')) {
            return;
        }

        DB::table('payment_methods')
            ->where('code', 'transfer')
            ->update([
                'name' => 'Transfer Bank (BCA / BRI)',
                'description' => 'Instruksi rekening resmi muncul setelah konfirmasi',
                'config' => json_encode([
                    'bank_accounts' => [
                        [
                            'id' => 'bca-1',
                            'bank_name' => 'Bank BCA',
                            'account_number' => '0891234567',
                            'account_holder' => 'PT WOWIN PURNOMO PUTERA',
                            'is_active' => true,
                        ],
                        [
                            'id' => 'bri-1',
                            'bank_name' => 'Bank BRI',
                            'account_number' => '0123-01-000456-53-0',
                            'account_holder' => 'PT SANKE BERSINAR TERANG',
                            'is_active' => true,
                        ],
                    ],
                ]),
                'updated_at' => now(),
            ]);
    }
};
