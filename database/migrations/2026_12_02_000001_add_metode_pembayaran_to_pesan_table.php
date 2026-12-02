<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('pesan', 'metode_pembayaran')) {
            Schema::table('pesan', function (Blueprint $table) {
                $table->string('metode_pembayaran', 20)->default('midtrans')->after('metode_pengiriman');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('pesan', 'metode_pembayaran')) {
            Schema::table('pesan', function (Blueprint $table) {
                $table->dropColumn('metode_pembayaran');
            });
        }
    }
};
