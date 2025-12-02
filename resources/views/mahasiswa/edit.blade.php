<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <title>Edit Mahasiswa</title>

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
                <span>Dashboard</span>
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

                <h1 class="h3 mb-2 text-gray-800">Edit Mahasiswa</h1>
                <p class="mb-4">Edit data mahasiswa.</p>

                <form action="/mahasiswa/edit/{{ $data->id}}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <input type="hidden" name="id" value="{{ $data->id }}">

                    <!-- NBI -->
                    <div class="mb-3">
                        <label class="form-label">NBI</label>
                        <input type="text" class="form-control" name="nbi" value="{{ $data->nbi }}">
                    </div>

                    <!-- Nama -->
                    <div class="mb-3">
                        <label class="form-label">Nama Mahasiswa</label>
                        <input type="text" class="form-control" name="nama" value="{{ $data->nama }}">
                    </div>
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

                    @if($data->foto)
                    <img src="{{ asset('storage/'.$data->foto) }}" width="120" class="mb-3">
                    @endif

                    <button class="btn btn-primary">Submit</button>

                </form>

            </div>
        </div>
    </div>
</div>

</body>
</html>
