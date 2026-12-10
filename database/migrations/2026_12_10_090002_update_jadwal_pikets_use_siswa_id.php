<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Bersihkan baris lama yang belum memiliki relasi siswa_id
        DB::table('jadwal_pikets')->delete();

        Schema::table('jadwal_pikets', function (Blueprint $table) {
            $table->dropColumn('nama_siswa');
            $table->foreignId('siswa_id')->after('hari')->constrained('siswas')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('jadwal_pikets', function (Blueprint $table) {
            $table->dropForeign(['siswa_id']);
            $table->dropColumn('siswa_id');
            $table->string('nama_siswa')->after('hari');
        });
    }
};
