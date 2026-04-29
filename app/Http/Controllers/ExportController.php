<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ExportController extends Controller
{
    public function exportCsv()
    {
        $biodata = \App\Models\Biodata::all();
        $filename = "biodata_export_" . date('Y-m-d') . ".csv";
        
        $handle = fopen('php://output', 'w');
        fputcsv($handle, [
            'Nama Lengkap', 'Tempat Lahir', 'Tanggal Lahir', 'Jenis Kelamin', 
            'Agama', 'Kewarganegaraan'
        ]);

        foreach ($biodata as $row) {
            fputcsv($handle, [
                $row->nama_lengkap, $row->tempat_lahir, $row->tanggal_lahir, 
                $row->jenis_kelamin, $row->agama, $row->kewarganegaraan
            ]);
        }

        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        
        fclose($handle);
        exit;
    }
}
