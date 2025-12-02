<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <title>Tambah Mata Kuliah</title>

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
        </ul>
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

                <h1 class="h3 mb-2 text-gray-800">Tambah Mata Kuliah</h1>
                <p class="mb-4">Silakan isi data mata kuliah.</p>

                <form action="/matakuliah/add" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Nama Mata Kuliah</label>
                        <input type="text" class="form-control" name="nama_mk">
                        <div class="form-text">Ex: Pemrograman Web</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">SKS</label>
                        <input type="number" class="form-control" name="sks">
                        <div class="form-text">Ex: 3</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Dosen Pengampu</label>
                        <input type="text" class="form-control" name="dosen">
                        <div class="form-text">Ex: Budi Santoso</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Kelas</label>
                        <input type="text" class="form-control" name="kelas">
                        <div class="form-text">Ex: A</div>
                    </div>

                    <button type="submit" class="btn btn-primary">Submit</button>
                </form>

            </div>
        </div>

    </div>

</div>

</body>
</html>
