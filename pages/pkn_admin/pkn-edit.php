<?php 
  include '../../koneksi.php';
  $id = $_GET['id_pkn'];
  if(!isset($_GET['id_pkn'])) {
    echo "
    <script>
    alert('Tidak ada ID yang Terdeteksi');
    window.location = '../../pages/pkn_admin/pkn.php';
    </script>
    ";
  }
  
  $sql = "SELECT * FROM tb_pkn WHERE id_pkn = '$id'";
  $result = mysqli_query($koneksi, $sql);
  $data = mysqli_fetch_assoc($result);
    if (!$data) {
        echo "
        <script>
        alert('Data tidak ditemukan');
        window.location = '../../pages/pkn_admin/pkn.php';
        </script>
        ";
        exit;
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>SIPASI</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="../../plugins/fontawesome-free/css/all.min.css">
  <!-- DataTables -->
  <link rel="stylesheet" href="../../plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
  <link rel="stylesheet" href="../../plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
  <link rel="stylesheet" href="../../plugins/datatables-buttons/css/buttons.bootstrap4.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="../../dist/css/adminlte.min.css">

  
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">
  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
    </ul>
  </nav>
  <!-- /.navbar -->

  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="#" class="brand-link">
    <img src="../../dist/img/logo_itn.png" alt="Logo" class="brand-image">
      <span class="brand-text font-weight-bold">S I P A S I</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
          <li class="nav-item">
            <a href="../../pages/admin/index.php" class="nav-link">
              <i class="nav-icon fas fa-home"></i>
              <p>
                Dashboard
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="../../pages/dosen/dosen.php" class="nav-link ">
              <i class="nav-icon fas fa-user"></i>
              <p>
                Dosen
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="../../pages/skripsi_admin/skripsi.php" class="nav-link">
              <i class="nav-icon fas fa-book"></i>
              <p>
                Tugas Akhir
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="../../pages/pkn_admin/pkn.php" class="nav-link active">
              <i class="nav-icon fas fa-briefcase"></i>
              <p>
                Praktek Kerja Nyata
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="../../auth/logout.php" class="nav-link">
              <i class="nav-icon fas fa-sign-out-alt"></i>
              <p>
                Logout
              </p>
            </a>
          </li>
      </nav>  
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Tambah Data Praktek Kerja Nyata</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">PKN</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <!-- left column -->
          <div class="col-md-12">
            <!-- jquery validation -->
            <div class="card card-primary">
              <div class="card-header">
                <h3 class="card-title">Masukkan Data</h3>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
              <div class="card-body">
                <form action="../../pages/pkn_admin/pkn-proses.php" method="post">
                <input type="hidden" name="id_pkn" value="<?= htmlspecialchars($data['id_pkn'] ?? '') ?>">
                    <div class="form-group">
                    <label for="nim">NIM</label>
                      <input class="form-control input" type="text" name="nim" 
                        id="nim" placeholder="NIM" value="<?php echo $data['nim'] ?>"/>
                    </div>
                    <div class="form-group">
                    <label for="nama">Nama</label>
                      <input class="form-control input" type="text" name="nama"
                        id="nama" placeholder="Nama" value="<?php echo $data['nama'] ?>"/>
                    </div>
                    <div class="form-group">
                    <label for="tglmulai">Tanggal Mulai</label>
                      <input class="form-control input" type="date" name="tglmulai"
                        id="tglmulai" placeholder="Tanggal Mulai" value="<?php echo $data['tglmulai'] ?>"/>
                    </div>
                    <div class="form-group">
                    <label for="tglselesai">Tanggal Selesai</label>
                      <input class="form-control input" type="date" name="tglselesai"
                        id="tglselesai" placeholder="Tanggal Selesai" value="<?php echo $data['tglselesai'] ?>"/>
                    </div>
                    <div class="form-group">
                    <label for="instansi">Instansi</label>
                      <input class="form-control input" type="text" name="instansi"
                        id="instansi" placeholder="Instansi" value="<?php echo $data['instansi'] ?>"/>
                    </div>
                    <div class="form-group">
                    <label for="alamat">Alamat</label>
                      <input class="form-control input" type="text" name="alamat"
                        id="alamat" placeholder="Alamat" value="<?php echo $data['alamat'] ?>"/>
                    </div>
                    <div class="form-group">
                    <label for="namakontakpkn">Nama Kontak Person Tempat PKN</label>
                      <input class="form-control input" type="text" name="namakontakpkn"
                        id="namakontakpkn" placeholder="Nama Kontak Person Tempat PKN" value="<?php echo $data['namakontakpkn'] ?>"/>
                    </div>
                    <div class="form-group">
                    <label for="telepon">Nama</label>
                      <input class="form-control input" type="number" name="telepon"
                        id="telepon" placeholder="Nama" value="<?php echo $data['telepon'] ?>"/>
                    </div>
                    <div class="form-group">
                    <label for="bidang">Bidang</label>
                      <input class="form-control input" type="text" name="bidang"
                        id="bidang" placeholder="Bidang" value="<?php echo $data['bidang'] ?>"/>
                    </div>
                    <div class="form-group">
                    <label for="judul">Judul</label>
                      <input class="form-control input" type="text" name="judul"
                        id="judul" placeholder="Judul" value="<?php echo $data['judul'] ?>"/>
                    </div>
                    <div class="form-group">
                    <label for="periode">Periode</label>
                    <select class="form-control" name="periode" id="periode" required>
                        <option value="">-- Pilih Periode --</option>
                        <?php
                        include '../../koneksi.php';
                        // Ambil periode dari tabel tb_periode
                        $query = "SELECT * FROM tb_periode ORDER BY periode DESC";
                        $result = mysqli_query($koneksi, $query);
                        
                        while ($row = mysqli_fetch_assoc($result)) {
                          echo "<option value='{$row['periode']}'>{$row['periode']}</option>";
                        }
                        ?>
                      </select>
                    </div>
                </div>
                <!-- /.card-body -->
                <div class="card-footer">
                <button type="submit" class="btn btn-simpan btn-primary" name="edit">Simpan</button> </div>
              </form>
            </div>
            </div>

        </div>
        <!-- /.row -->
      </div><!-- /.container-fluid -->
    </section>

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
  <!-- /.control-sidebar -->
</div>
    <!-- ./wrapper -->

    <!-- jQuery -->
    <script src="../../plugins/jquery/jquery.min.js"></script>
    <!-- Bootstrap 4 -->
    <script src="../../plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <!-- AdminLTE App -->
    <script src="../../dist/js/adminlte.min.js"></script>
</body>
</html>