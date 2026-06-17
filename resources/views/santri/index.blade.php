<!DOCTYPE html>
<html>
<head>
    <title>Data Santri</title>
</head>
<body>

    <h1>Data Santri</h1>

    <p>Total Santri: {{ $santri->count() }}</p>

    <h3>Statistik Hasil Clustering</h3>

    <ul>
        <li>Sangat Baik: {{ $sangatBaik }}</li>
        <li>Baik: {{ $baik }}</li>
        <li>Perlu Pembinaan: {{ $perluPembinaan }}</li>
    </ul>

    <a href="/santri/cluster">
        Proses K-Means
    </a>

    <br><br>

    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>Nama</th>
            <th>JK</th>
            <th>Akademik</th>
            <th>Hafalan</th>
            <th>Tugas</th>
            <th>Diskusi</th>
            <th>Ujian Lisan</th>
            <th>Kehadiran</th>
            <th>Ujian Tertulis</th>
            <th>Murajaah</th>
            <th>Cluster</th>
            <th>Kategori</th>
        </tr>

        @foreach($santri as $s)
        <tr>
            <td>{{ $s->nama }}</td>
            <td>{{ $s->jenis_kelamin }}</td>
            <td>{{ $s->nilai_akademik }}</td>
            <td>{{ $s->hafalan }}</td>
            <td>{{ $s->tugas_tepat_waktu }}</td>
            <td>{{ $s->keaktifan_diskusi }}</td>
            <td>{{ $s->nilai_ujian_lisan }}</td>
            <td>{{ $s->kehadiran_persen }}</td>
            <td>{{ $s->nilai_ujian_tertulis }}</td>
            <td>{{ $s->frekuensi_murajaah }}</td>
            <td>{{ $s->cluster }}</td>
            <td>{{ $s->kategori }}</td>
        </tr>
        @endforeach

    </table>

</body>
</html>