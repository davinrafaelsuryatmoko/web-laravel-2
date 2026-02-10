<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'MVC PHP')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background-color: #f5f5f5; }
        .navbar-custom { background-color: #2d3748; padding: 15px 0; }
        .navbar-brand { color: white !important; font-weight: bold; font-size: 1.3rem; }
        .navbar-nav .nav-link { color: #cbd5e0 !important; margin-left: 20px; }
        .navbar-nav .nav-link:hover { color: white !important; }
        .content-wrapper { max-width: @yield('max-width', '1200px'); margin: 40px auto; padding: 0 20px; }
        .card-custom { border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); border: none; margin-top: 30px; }
        .card-header-custom { background-color: #007bff; color: white; padding: 15px 20px; border-radius: 8px 8px 0 0; display: flex; justify-content: space-between; align-items: center; }
        .card-header-custom h4 { margin: 0; font-size: 1.3rem; }
        .btn-tambah { background-color: #28a745; color: white; border: none; padding: 8px 20px; border-radius: 5px; }
        .btn-tambah:hover { background-color: #218838; color: white; }
        .table-wrapper { background: white; padding: 20px; border-radius: 0 0 8px 8px; }
        .table thead { background-color: #e3f2fd; }
        .table thead th { border: none; color: #333; font-weight: 600; padding: 15px; }
        .table tbody td { padding: 15px; vertical-align: middle; }
        .table tbody tr { border-bottom: 1px solid #e0e0e0; }
        .table tbody tr:last-child { border-bottom: none; }
        .btn-edit { background-color: #28a745; color: white; border: none; padding: 6px 12px; border-radius: 4px; margin-right: 5px; }
        .btn-edit:hover { background-color: #218838; color: white; }
        .btn-delete { background-color: #dc3545; color: white; border: none; padding: 6px 12px; border-radius: 4px; }
        .btn-delete:hover { background-color: #c82333; color: white; }
        .card-body-custom { padding: 30px; background: white; border-radius: 0 0 8px 8px; }
        .form-label { font-weight: 600; color: #333; margin-bottom: 8px; }
        .form-control { border: 1px solid #ced4da; border-radius: 5px; padding: 10px 15px; }
        .form-control:focus { border-color: #007bff; box-shadow: 0 0 0 0.2rem rgba(0,123,255,0.25); }
        .btn-primary { background-color: #007bff; border: none; padding: 10px 25px; border-radius: 5px; font-weight: 500; }
        .btn-primary:hover { background-color: #0056b3; }
        .btn-secondary { background-color: #6c757d; border: none; padding: 10px 25px; border-radius: 5px; font-weight: 500; }
        .btn-secondary:hover { background-color: #5a6268; }
        .invalid-feedback { display: block; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container-fluid" style="max-width: 1200px;">
            <a class="navbar-brand" href="/">LARAVEL PHP</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('mahasiswa.index') }}">Mahasiswa</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('about') }}">About</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="content-wrapper">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>