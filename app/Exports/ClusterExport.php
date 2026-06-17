<?php

namespace App\Exports;

use App\Models\Santri;
use Maatwebsite\Excel\Concerns\FromCollection;

class ClusterExport implements FromCollection
{
    public function collection()
    {
        return Santri::select(
            'id',
            'nama',
            'cluster',
            'kategori'
        )->get();
    }
}