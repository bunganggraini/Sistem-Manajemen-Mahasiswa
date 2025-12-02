<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <title>SB Admin 2 - Mahasiswa</title>

    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,300,400,600,700,800,900"
        rel="stylesheet">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <link href="vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">

</head>

<body id="page-top">

    <div id="wrapper">

        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="/dashboard">
                <div class="sidebar-brand-icon rotate-n-15">
                    <i class="fas fa-laugh-wink"></i>
                </div>
                <div class="sidebar-brand-text mx-3">SB Admin <sup>2</sup></div>
            </a>

            <hr class="sidebar-divider my-0">

            <li class="nav-item">
                <a class="nav-link" href="/dashboard">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Praktikan</span></a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="/mahasiswa">
                    <i class="fas fa-list"></i>
                    <span>Mahasiswa</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="/matakuliah">
                    <i class="fas fa-list"></i>
                    <span>Matakuliah</span>
                </a>
            </li>

            <hr class="sidebar-divider d-none d-md-block">

            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>

        </ul>

        <div id="content-wrapper" class="d-flex flex-column">
            <br>

            <div id="content">
                <div class="container-fluid">

                    <h1 class="h3 mb-2 text-gray-800">Data Mahasiswa</h1>
                    <p class="mb-4">Daftar mahasiswa beserta mata kuliah dan praktikum.</p>

                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Data Mahasiswa</h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">

                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Foto</th>
                                            <th>NBI</th>
                                            <th>Nama</th>
                                            <th>Matakuliah</th>
                                            <th>Praktikum</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach ($data as $item)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>

                                            <td>
                                                @if ($item->foto)
                                                <img src="{{ asset('storage/'.$item->foto) }}" width="60" height="60" class="rounded">
                                                @else
                                                <span>Tidak ada</span>
                                                @endif
                                            </td>

                                            <td>{{ $item->nbi }}</td>
                                            <td>{{ $item->nama }}</td>
                                            <td>{{ $item->matakuliah->nama_mk ?? '-' }}</td>
                                            <td>{{ $item->bunga->praktikum ?? '-' }}</td>

                                            <td>
                                                <a href="/mahasiswa/edit/{{ $item->id }}" class="btn btn-warning">Edit</a>
                                                <a href="/mahasiswa/delete/{{ $item->id }}" class="btn btn-danger m-1">Hapus</a>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>

                                </table>

                                <a href="/mahasiswa/add" class="btn btn-primary">Tambah</a>

                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright © Your Website 2020</span>
                    </div>
                </div>
            </footer>

        </div>

    </div>

    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

    <script src="vendor/datatables/jquery.dataTables.min.js"></script>
    <script src="vendor/datatables/dataTables.bootstrap4.min.js"></script>

    <script src="js/sb-admin-2.min.js"></script>
    <script src="js/demo/datatables-demo.js"></script>

</body>

</html>
