<?php

namespace App\Imports;

use App\Models\Santri;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class SantriImport implements ToModel, WithHeadingRow
{
   public function model(array $row)
{
    return new Santri([
        'nama' => $row['nama'],
        'jenis_kelamin' => $row['lp'],

        'nilai_akademik' => $row['nilai_akademik'],
        'hafalan' => $row['hafalan'],
        'tugas_tepat_waktu' => $row['tugas_tepat_waktu'],
        'keaktifan_diskusi' => $row['keaktifan_diskusi'],
        'nilai_ujian_lisan' => $row['nilai_ujian_lisan'],
        'kehadiran_persen' => $row['kehadiran_persen'],
        'nilai_ujian_tertulis' => $row['nilai_ujian_tertulis'],
        'frekuensi_murajaah' => $row['frekuensi_murajaah'],
    ]);
}
}