<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Sistem Klasifikasi Santri</title>
    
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

<div class="text-center mb-4">

    <h1 class="fw-bold text-success">
        <i class="bi bi-moon-stars-fill"></i>
        Sistem Klasifikasi Santri
    </h1>

    <p class="text-muted">
        Analisis Prestasi Santri Menggunakan Algoritma K-Means Clustering
    </p>

</div>
    <div class="row justify-content-center">

        <div class="col-md-8">

            <div class="card shadow-lg border-0">

                <div class="card-header bg-success text-white text-center">
                    <h2> Sistem Klasifikasi Santri</h2>
                    <small>Algoritma K-Means Clustering</small>
                </div>

                <div class="card-body">

                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    @endif
                    @if ($errors->any())
                    <div class="alert alert-danger">
                          <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                         </ul>
                    </div>
                  @endif
                    

                    <div class="card shadow border-0 mb-4">

    <div class="card-body text-center">

        <i class="bi bi-database-fill fs-1 text-success"></i>

        <h5 class="mt-2">
            Total Dataset
        </h5>

        <h1 class="fw-bold text-success">
            {{ $jumlahSantri }}
        </h1>

        <small class="text-muted">
            Data Santri Tersimpan
        </small>

    </div>

</div>

                    <h5 class="mb-3">
                        Upload Dataset Baru
                    </h5>

                    <form action="/santri/import" method="POST" enctype="multipart/form-data">
                        @csrf

                        <input
                            type="file"
                            name="file"
                            class="form-control mb-3"
                            required>

                        <button
                        class="btn btn-success w-100">

                         <i class="bi bi-cloud-arrow-up-fill"></i>
                        Upload Dataset

                        </button>
                    </form>

                    <hr>

                    <div class="d-grid gap-2">

                        <form action="/santri/hapus" method="POST">
                            @csrf

                        <button
                        class="btn btn-danger w-100">

                        <i class="bi bi-trash-fill"></i>
                        Hapus Dataset

</button>
                        </form>

                        <form action="/logout" method="POST">
                            @csrf

                            <button
                        class="btn btn-secondary w-100">

                        <i class="bi bi-box-arrow-right"></i>
                        Logout

                        </button>
                        </form>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>