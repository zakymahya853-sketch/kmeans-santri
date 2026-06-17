<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Santri extends Model
{
    protected $table = 'santri';

    protected $fillable = [
        'nama',
        'jenis_kelamin',
        'nilai_akademik',
        'hafalan',
        'tugas_tepat_waktu',
        'keaktifan_diskusi',
        'nilai_ujian_lisan',
        'kehadiran_persen',
        'nilai_ujian_tertulis',
        'frekuensi_murajaah',
        'cluster',
        'kategori'
    ];
}