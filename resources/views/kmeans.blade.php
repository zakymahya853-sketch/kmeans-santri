<!DOCTYPE html>
<html>
<head>
    <title>Proses K-Means</title>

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

    <div class="row justify-content-center">

        <div class="col-md-8">

            <div class="card shadow-lg border-0">

                <div class="card-header bg-success text-white text-center">

                    <h3>
                        <i class="bi bi-cpu-fill"></i>
                        Proses K-Means Clustering
                    </h3>

                </div>

                <div class="card-body text-center p-5">

                    <h5 class="text-muted">
                        Total Dataset Santri
                    </h5>

                    <h1 class="fw-bold text-success">
                        {{ $jumlahSantri }}
                    </h1>

                    <p class="text-muted">
                        Data siap diproses menggunakan algoritma K-Means
                    </p>

                    <hr>

                    @if($jumlahSantri > 0)

                        <a href="/santri/cluster"
                           class="btn btn-warning btn-lg px-5">

                            <i class="bi bi-play-circle-fill"></i>

                            Mulai Clustering

                        </a>

                    @else

                        <button
                            class="btn btn-secondary btn-lg"
                            disabled>

                            Dataset Belum Ada

                        </button>

                    @endif

                    <!-- JARAK BESAR -->

                    <div style="margin-top: 100px;">

                        <a href="/upload"
                           class="btn btn-secondary">

                            <i class="bi bi-arrow-left-circle-fill"></i>

                            Kembali

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>