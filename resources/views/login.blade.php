<!DOCTYPE html>
<html>
<head>
    <title>Login Admin - SANTRI AI</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body
style="
background:#f8faf9;
background-image:url('https://www.transparenttextures.com/patterns/arabesque.png');
">

<div class="container">

    <div class="row justify-content-center align-items-center"
         style="min-height:100vh;">

        <div class="col-md-5">

            <div class="card shadow-lg border-0">

                <div class="card-body p-5">

                    <!-- Logo -->

                    <div class="text-center mb-4">

                        <h1 class="fw-bold text-success">

                            <i class="bi bi-mortarboard-fill"></i>

                            SANTRI AI

                        </h1>

                        <p class="text-muted">
                            Sistem Klasifikasi Santri Berbasis Algoritma K-Means
                        </p>

                    </div>

                    <!-- Pesan Error -->

                    @if(session('error'))

                        <div class="alert alert-danger">

                            <i class="bi bi-exclamation-triangle-fill"></i>

                            {{ session('error') }}

                        </div>

                    @endif

                    <!-- Form Login -->

                    <form method="POST" action="/login">

                        @csrf

                        <div class="mb-3">

                            <label class="form-label">
                                <i class="bi bi-envelope-fill"></i>
                                Email
                            </label>

                            <input
                                type="email"
                                name="email"
                                class="form-control"
                                placeholder="Masukkan email admin"
                                required>

                        </div>

                        <div class="mb-4">

                            <label class="form-label">
                                <i class="bi bi-lock-fill"></i>
                                Password
                            </label>

                            <input
                                type="password"
                                name="password"
                                class="form-control"
                                placeholder="Masukkan password"
                                required>

                        </div>

                        <button
                            type="submit"
                            class="btn btn-success w-100">

                            <i class="bi bi-box-arrow-in-right"></i>

                            Login

                        </button>

                    </form>

                    <hr>

                    <div class="text-center">

                        <small class="text-muted">

                            <i class="bi bi-moon-stars-fill text-success"></i>

                            Pondok Pesantren Digital

                        </small>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>