<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kas_rayons', function (Blueprint $table) {
            $table->foreignId('siswa_id')->nullable()->after('id')->constrained('siswas')->nullOnDelete();
            $table->string('bulan_tagihan', 7)->nullable()->after('tanggal');
            $table->bigInteger('saldo_awal')->default(0)->after('nominal');
            $table->bigInteger('saldo_akhir')->default(0)->after('saldo_awal');
            $table->string('bukti_struk')->nullable()->after('saldo_akhir');
        });
    }

    public function down(): void
    {
        Schema::table('kas_rayons', function (Blueprint $table) {
            $table->dropForeign(['siswa_id']);
            $table->dropColumn(['siswa_id', 'bulan_tagihan', 'saldo_awal', 'saldo_akhir', 'bukti_struk']);
        });
    }
};
