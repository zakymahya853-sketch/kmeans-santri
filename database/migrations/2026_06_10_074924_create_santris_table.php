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
    Schema::create('santri', function (Blueprint $table) {

        $table->id();

        $table->string('nama');
        $table->string('jenis_kelamin');

        $table->integer('nilai_akademik');
        $table->integer('hafalan');
        $table->integer('tugas_tepat_waktu');
        $table->integer('keaktifan_diskusi');
        $table->integer('nilai_ujian_lisan');
        $table->integer('kehadiran_persen');
        $table->integer('nilai_ujian_tertulis');
        $table->integer('frekuensi_murajaah');

        $table->integer('cluster')->nullable();

        $table->string('kategori')->nullable();

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
{
    Schema::dropIfExists('santri');
}
};