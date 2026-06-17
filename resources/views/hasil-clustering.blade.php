<!DOCTYPE html>
<html>
<head>
    <title>Hasil Clustering</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body
style="
background:#f8faf9;
background-image:url('https://www.transparenttextures.com/patterns/arabesque.png');
">
<div class="container mt-5">

    <h1>📊 Hasil Clustering Santri</h1>
    @if(session('success'))

<div class="alert alert-success">

    <i class="bi bi-check-circle-fill"></i>

    {{ session('success') }}

</div>

@endif


    <hr>
<div class="card shadow mb-4">

    <div class="card-header bg-success text-white">
        Informasi Proses Clustering
    </div>

    <div class="card-body">

        <div class="row text-center">

            <div class="col-md-4">
                <h5>Total Data</h5>
                <h2>{{ count($santri) }}</h2>
            </div>

            <div class="col-md-4">
                <h5>Jumlah Cluster</h5>
                <h2>3</h2>
            </div>

            <div class="col-md-4">
                <h5>Jumlah Iterasi</h5>
                <h2>{{ $jumlahIterasi }}</h2>
            </div>

        </div>

    </div>

</div>
    
<div class="card shadow mb-4">

    <div class="card-header bg-success text-white">
        Statistik Clustering
    </div>

    <div class="card-body">

        <ul class="list-group">

            <li class="list-group-item">
                ⭐ Sangat Baik :
                <strong>{{ $sangatBaik }}</strong>
                Santri
                ({{ $persenSangatBaik }}%)
            </li>

            <li class="list-group-item">
                👍 Baik :
                <strong>{{ $baik }}</strong>
                Santri
                ({{ $persenBaik }}%)
            </li>

            <li class="list-group-item">
                ⚠ Perlu Pembinaan :
                <strong>{{ $perluPembinaan }}</strong>
                Santri
                ({{ $persenPerluPembinaan }}%)
            </li>

        </ul>

    </div>

</div>
    <!-- Diagram dan Ringkasan -->

    <div class="card shadow mb-4">

        <div class="card-header bg-primary text-white">
            Distribusi Hasil Clustering
        </div>

        <div class="card-body">

            <div class="row">

                <div class="col-md-6">
                    <canvas id="clusterChart"></canvas>
                </div>

                <div class="col-md-6">

                    <h5 class="mb-3">Ringkasan Hasil</h5>

                    <ul class="list-group">

                        <li class="list-group-item d-flex justify-content-between">
                            <span>Sangat Baik</span>
                            <strong>{{ $sangatBaik }}</strong>
                        </li>

                        <li class="list-group-item d-flex justify-content-between">
                            <span>Baik</span>
                            <strong>{{ $baik }}</strong>
                        </li>

                        <li class="list-group-item d-flex justify-content-between">
                            <span>Perlu Pembinaan</span>
                            <strong>{{ $perluPembinaan }}</strong>
                        </li>

                    </ul>

                </div>

            </div>

        </div>

    </div>
    <div class="card shadow mb-4">

    <div class="card-header bg-dark text-white">
        Nilai Centroid Akhir
    </div>

    <div class="card-body">

        <table class="table table-bordered">

            <thead>

                <tr>
                    <th>Cluster</th>
                    <th>Rata-rata Centroid</th>
                </tr>

            </thead>

            <tbody>

                @foreach($centroids as $index => $centroid)

                <tr>

                    <td>
                        C{{ $index + 1 }}
                    </td>

                    <td>
                        {{ round(array_sum($centroid) / count($centroid), 2) }}
                    </td>

                </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</div>

    <!-- Tabel Hasil Clustering -->

    <div class="card shadow">

        <div class="card-header bg-dark text-white">
            Data Hasil Clustering
        </div>

        <div class="card-body">

            <table class="table table-hover table-bordered">
                <thead class="table-success">

                    <tr>
                        <th>No</th>
                        <th>ID</th>
                        <th>Nama</th>
                        <th>Cluster</th>
                        <th>Kategori</th>
                    </tr>

                </thead>

                <tbody>

                    @foreach($santri as $s)

                    <tr>

                        <td>{{ $loop->iteration }}</td>

                        <td>{{ $s->id }}</td>

                        <td>{{ $s->nama }}</td>

                        <td>C{{ $s->cluster }}</td>

                        <td>

                            @if($s->kategori == 'Sangat Baik')

<span class="badge bg-success">
    ⭐ Sangat Baik
</span>

@elseif($s->kategori == 'Baik')

<span class="badge bg-primary">
    👍 Baik
</span>

@else

<span class="badge bg-danger">
    ⚠ Perlu Pembinaan
</span>

@endif

                        </td>

                    </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    </div>

    <br>

    <a href="/download-cluster"
       class="btn btn-success">
        📥 Download Hasil Excel
    </a>

    <a href="/upload"
       class="btn btn-secondary">
        ⬅ Kembali
    </a>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

const ctx = document.getElementById('clusterChart');

new Chart(ctx, {

    type: 'pie',

    data: {

        labels: [
            'Sangat Baik',
            'Baik',
            'Perlu Pembinaan'
        ],

        datasets: [{

            data: [
                {{ $sangatBaik }},
                {{ $baik }},
                {{ $perluPembinaan }}
            ]

        }]

    }

});

</script>

</body>
</html>