<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Tambah Mahasiswa</title>

    <link href="/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="/css/sb-admin-2.min.css" rel="stylesheet">
    <link href="/vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">
</head>

<body id="page-top">

<div id="wrapper">
    <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
        <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.html">
            <div class="sidebar-brand-icon rotate-n-15">
                <i class="fas fa-laugh-wink"></i>
            </div>
            <div class="sidebar-brand-text mx-3">SB Admin <sup>2</sup></div>
        </a>
        <hr class="sidebar-divider my-0">
        <li class="nav-item">
            <a class="nav-link" href="/dashboard">
                <i class="fas fa-fw fa-tachometer-alt"></i>
                <span>Praktikan</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="/mahasiswa">
                <i class="fas fa-book"></i>
                <span>Mahasiswa</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="/matakuliah">
                <i class="fas fa-book"></i>
                <span>Matakuliah</span>
            </a>
        </li>
    </ul>
    <div id="content-wrapper" class="d-flex flex-column">
        <br>

        <div id="content">
            <div class="container-fluid">

                <h1 class="h3 mb-2 text-gray-800">Tambah Mahasiswa</h1>
                <p class="mb-4">Silakan isi data mahasiswa dengan benar.</p>

                <form action="/mahasiswa/add" method="POST" enctype="multipart/form-data">
                    @csrf

                    <!-- NBI -->
                    <div class="mb-3">
                        <label class="form-label">NBI</label>
                        <input type="text" class="form-control" name="nbi">
                        <div class="form-text">Ex: 1462300100</div>
                    </div>

                    <!-- Nama -->
                    <div class="mb-3">
                        <label class="form-label">Nama Mahasiswa</label>
                        <input type="text" class="form-control" name="nama">
                        <div class="form-text">Ex: Bunga Amelia</div>
                    </div>

                    <!-- ID MK -->
                    <div class="mb-3">
                        <label class="form-label">Mata Kuliah</label>
                        <select class="form-control" name="id_mk">
                            <option value="">-- Pilih Mata Kuliah --</option>
                            @foreach($matakuliahs as $mk)
                                <option value="{{ $mk->id }}">{{ $mk->nama_mk }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- ID Praktikan -->
                    <div class="mb-3">
                        <label class="form-label">Praktikum</label>
                        <select class="form-control" name="id_prak">
                            <option value="">-- Pilih Praktikum --</option>
                            @foreach($bungas as $p)
                                <option value="{{ $p->id }}">{{ $p->id }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Foto -->
                    <div class="mb-3">
                        <label class="form-label">Foto Profil</label>
                        <input type="file" class="form-control" name="foto">
                    </div>

                    <button type="submit" class="btn btn-primary">Tambah Mahasiswa</button>
                </form>

            </div>
        </div>

    </div>

</div>

</body>
</html>
