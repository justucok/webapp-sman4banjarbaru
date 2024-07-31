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
        Schema::table('surveys', function (Blueprint $table) {
            $table->unsignedBigInteger('id_kualitas_pengajaran')->nullable()->after('id');
            $table->foreign('id_kualitas_pengajaran')->references('id')->on('values')->onDelete('set null');
            $table->unsignedBigInteger('id_fasilitas_sekolah')->nullable()->after('id');
            $table->foreign('id_fasilitas_sekolah')->references('id')->on('values')->onDelete('set null');
            $table->unsignedBigInteger('id_lingkungan_sekolah')->nullable()->after('id');
            $table->foreign('id_lingkungan_sekolah')->references('id')->on('values')->onDelete('set null');
            $table->unsignedBigInteger('id_dukungan_administrasi')->nullable()->after('id');
            $table->foreign('id_dukungan_administrasi')->references('id')->on('values')->onDelete('set null');
            $table->unsignedBigInteger('id_komunikasi')->nullable()->after('id');
            $table->foreign('id_komunikasi')->references('id')->on('values')->onDelete('set null');
            $table->unsignedBigInteger('id_keterlibatan_orangtua')->nullable()->after('id');
            $table->foreign('id_keterlibatan_orangtua')->references('id')->on('values')->onDelete('set null');
            $table->unsignedBigInteger('id_kesejahteraan_siswa')->nullable()->after('id');
            $table->foreign('id_kesejahteraan_siswa')->references('id')->on('values')->onDelete('set null');
            $table->unsignedBigInteger('id_prestasi_akademik')->nullable()->after('id');
            $table->foreign('id_prestasi_akademik')->references('id')->on('values')->onDelete('set null');
            $table->unsignedBigInteger('id_kegiatan_ekstrakulikuler')->nullable()->after('id');
            $table->foreign('id_kegiatan_ekstrakulikuler')->references('id')->on('values')->onDelete('set null');
            $table->unsignedBigInteger('id_pengalaman_keseluruhan')->nullable()->after('id');
            $table->foreign('id_pengalaman_keseluruhan')->references('id')->on('values')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('surveys', function (Blueprint $table) {
            $table->dropColumn('id_kualitas_pengajaran');
            $table->dropColumn('id_fasilitas_sekolah');
            $table->dropColumn('id_lingkungan_sekolah');
            $table->dropColumn('id_dukungan_administrasi');
            $table->dropColumn('id_komunikasi');
            $table->dropColumn('id_keterlibatan_orangtua');
            $table->dropColumn('id_kesejahteraan_siswa');
            $table->dropColumn('id_prestasi_akademik');
            $table->dropColumn('id_kegiatan_ekstrakulikuler');
            $table->dropColumn('id_pengalaman_keseluruhan');
        });
    }
};
