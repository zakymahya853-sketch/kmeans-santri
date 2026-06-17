<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\SantriImport;

class ImportController extends Controller
{
    public function import(Request $request)
    {
        Excel::import(
            new SantriImport,
            $request->file('file')
        );

        return back()->with(
            'success',
            'Data berhasil diimport'
        );
    }
}