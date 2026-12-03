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
        if (!Schema::hasColumn('bundlings', 'is_archived')) {
            Schema::table('bundlings', function (Blueprint $table) {
                $table->boolean('is_archived')->default(false)->after('price_before')->index();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('bundlings', 'is_archived')) {
            Schema::table('bundlings', function (Blueprint $table) {
                $table->dropColumn('is_archived');
            });
        }
    }
};
