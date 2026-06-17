<?php

namespace App\Http\Controllers;
use App\Exports\ClusterExport;
use App\Models\Santri;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\SantriImport;
use Illuminate\Http\Request;

class SantriController extends Controller
{
 public function import(Request $request)
{
    try {

        $request->validate([
    'file' => 'required|file|max:2048'
        ]);
        Santri::truncate();

        Excel::import(
            new SantriImport,
            $request->file('file')
        );

        return redirect('/kmeans')
            ->with('success', 'Dataset berhasil diupload');

    } catch (\Exception $e) {

        return redirect('/upload')
            ->with('error', $e->getMessage());

    }
}

    public function index()
{
    $santri = Santri::all();

    $sangatBaik = Santri::where('kategori', 'Sangat Baik')->count();
    $baik = Santri::where('kategori', 'Baik')->count();
    $perluPembinaan = Santri::where('kategori', 'Perlu Pembinaan')->count();

    return view('santri.index', compact(
        'santri',
        'sangatBaik',
        'baik',
        'perluPembinaan'
    ));
}
    public function cluster()
    {
        if (Santri::count() == 0) {
    return redirect('/upload')
        ->with('error', 'Silakan upload dataset terlebih dahulu');
}
        $data = Santri::all();

        if ($data->count() < 3) {
            return back()->with('error', 'Data santri minimal 3');
        }

        $records = [];

        foreach ($data as $s) {
            $records[] = [
                'id' => $s->id,
                'fitur' => [
                    $s->nilai_akademik,
                    $s->hafalan,
                    $s->tugas_tepat_waktu,
                    $s->keaktifan_diskusi,
                    $s->nilai_ujian_lisan,
                    $s->kehadiran_persen,
                    $s->nilai_ujian_tertulis,
                    $s->frekuensi_murajaah,
                ]
            ];
        }
        

        // Ambil 3 data pertama sebagai centroid awal
        $centroids = [
            $records[0]['fitur'],
            $records[1]['fitur'],
            $records[2]['fitur'],
        ];

        $maxIterasi = 20;

        for ($iter = 0; $iter < $maxIterasi; $iter++) {

            $clusters = [[], [], []];

            foreach ($records as $row) {

                $jarak = [];

                foreach ($centroids as $centroid) {

                    $sum = 0;

                    for ($i = 0; $i < count($row['fitur']); $i++) {
                        $sum += pow(
                            $row['fitur'][$i] - $centroid[$i],
                            2
                        );
                    }

                    $jarak[] = sqrt($sum);
                }

                $cluster = array_search(min($jarak), $jarak);

                $clusters[$cluster][] = $row;
            }

            $newCentroids = [];

            for ($c = 0; $c < 3; $c++) {

                if (count($clusters[$c]) == 0) {
                    $newCentroids[$c] = $centroids[$c];
                    continue;
                }

                $jumlahFitur = count($clusters[$c][0]['fitur']);

                $mean = array_fill(0, $jumlahFitur, 0);

                foreach ($clusters[$c] as $item) {
                    for ($i = 0; $i < $jumlahFitur; $i++) {
                        $mean[$i] += $item['fitur'][$i];
                    }
                }

                for ($i = 0; $i < $jumlahFitur; $i++) {
                    $mean[$i] /= count($clusters[$c]);
                }

                $newCentroids[$c] = $mean;
            }

            if ($newCentroids == $centroids) {

    session([
        'jumlah_iterasi' => $iter + 1
    ]);

    break;
}

            $centroids = $newCentroids;
        }

        // Hitung rata-rata centroid
        $nilaiCentroid = [];

        foreach ($centroids as $index => $centroid) {
            $nilaiCentroid[$index] =
                array_sum($centroid) / count($centroid);
        }

        arsort($nilaiCentroid);

        $ranking = array_keys($nilaiCentroid);

        $kategoriCluster = [];

        $kategoriCluster[$ranking[0]] = 'Sangat Baik';
        $kategoriCluster[$ranking[1]] = 'Baik';
        $kategoriCluster[$ranking[2]] = 'Perlu Pembinaan';

        foreach ($clusters as $clusterIndex => $items) {

            foreach ($items as $item) {

                Santri::where('id', $item['id'])->update([
                    'cluster' => $clusterIndex + 1,
                    'kategori' => $kategoriCluster[$clusterIndex]
                ]);
            }
        }
            session([
                'centroid_akhir' => $centroids
            ]);
        return redirect('/hasil-clustering')
            ->with('success', 'Clustering berhasil cuy');
    }
    public function hapusDataset()
{
    if (Santri::count() == 0) {
        return redirect('/upload')
            ->with('error', 'Tidak ada dataset untuk dihapus');
    }

    Santri::truncate();

    return redirect('/upload')
        ->with('success', 'Dataset berhasil dihapus');
}

public function hasil()
{
    $santri = Santri::all();

    $total = $santri->count();

    $sangatBaik = Santri::where(
        'kategori',
        'Sangat Baik'
    )->count();

    $baik = Santri::where(
        'kategori',
        'Baik'
    )->count();

    $perluPembinaan = Santri::where(
        'kategori',
        'Perlu Pembinaan'
    )->count();

    $persenSangatBaik = $total > 0
        ? round(($sangatBaik / $total) * 100, 2)
        : 0;

    $persenBaik = $total > 0
        ? round(($baik / $total) * 100, 2)
        : 0;

    $persenPerluPembinaan = $total > 0
        ? round(($perluPembinaan / $total) * 100, 2)
        : 0;
        $centroids = session('centroid_akhir');

        $jumlahIterasi = session('jumlah_iterasi');

    return view(
        'hasil-clustering',
        compact(
        'santri',
        'sangatBaik',
        'baik',
        'perluPembinaan',
        'persenSangatBaik',
        'persenBaik',
        'persenPerluPembinaan',
        'centroids',
        'jumlahIterasi'
)
    );
}
public function downloadCluster()
    {
    return Excel::download(
        new ClusterExport,
        'hasil_clustering.xlsx'
    );
}
}
