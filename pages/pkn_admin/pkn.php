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
            <a href="../../pages/dosen/dosen.php" class="nav-link">
              <i class="nav-icon fas fa-user"></i>
              <p>
                Dosen
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="../../pages/skripsi_admin/skripsi.php" class="nav-link ">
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
            <h1>Data Praktek Kerja Nyata</h1>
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
          <div class="col-12">
            <div class="card">
              <div class="card-header">
              <a href="../../pages/pkn_admin/pkn-tambah.php">
                    <button type="button" class="btn btn-primary">Tambah Data</button>
                </a>

                <!-- Dropdown for Period Filter -->
                <form method="get" class="form-inline">
                  <div class="form-group mt-2">
                    <label for="periode" class="mr-2">Filter Periode:</label>
                    <select name="periode" id="periode" class="form-control">
                      <option value="">-- Pilih Periode --</option>
                      <?php
                        include '../../koneksi.php';
                        // Get all unique periods from the database
                        $result = mysqli_query($koneksi, "SELECT DISTINCT periode FROM tb_pkn ORDER BY periode DESC");
                        $selected_periode = isset($_GET['periode']) ? $_GET['periode'] : ''; // Get selected periode from GET
                        while ($row = mysqli_fetch_assoc($result)) {
                          // Check if the period is selected
                          $selected = ($selected_periode == $row['periode']) ? 'selected' : '';
                          echo "<option value='{$row['periode']}' {$selected}>{$row['periode']}</option>";
                        }
                      ?>
                    </select>
                    <button type="submit" class="btn btn-secondary ml-2">Filter</button>
                  </div>
                </form>

              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <table id="example1" class="table table-bordered table-striped">
                  <thead>
                  <tr>
                    <th>No</th>
                    <th>NIM</th>
                    <th>Nama</th>
                    <th>Tanggal Mulai - Selesai</th>
                    <th>Nama Instansi</th>
                    <th>Alamat</th>
                    <th>Nama Kontak Person PKN</th>
                    <th>No HP/Telp. PKN</th>
                    <th>Bidang PKN</th>
                    <th>Judul</th>
                    <th>Periode</th>
                    <th>Dosen</th>                                            
                    <th>Action</th>
                  </tr>
                  </thead>
                  <tbody>
                    <?php
                    // If a period is selected, filter by period
                    $periode = isset($_GET['periode']) ? $_GET['periode'] : '';
                    $query = "SELECT * FROM tb_pkn";
                    if ($periode) {
                        $query .= " WHERE periode = '$periode'";
                    }
                    $semuadata = mysqli_query($koneksi, $query);
                    $no = 1;
                    while($data = mysqli_fetch_array($semuadata)){
                      $nim = $data['nim'];
                      $nama = $data['nama'];
                      $tglmulai = $data['tglmulai'];
                      $tglselesai = $data['tglselesai'];
                      $instansi = $data['instansi'];
                      $alamat = $data['alamat'];
                      $namakontakpkn = $data['namakontakpkn'];
                      $telepon = $data['telepon'];
                      $bidang = $data['bidang'];
                      $judul = $data['judul'];
                      $periode = $data['periode'];
                      $dosen = $data['dosen'];
                      $id = $data['id_pkn'];                     
                    ?>
                    <tr>
                      <td><?=$no;?></td>
                      <td><?=$nim;?></td>
                      <td><?=$nama;?></td>
                      <td><?=$tglmulai;?> / <?=$tglselesai;?></td>
                      <td><?=$instansi;?></td>
                      <td><?=$alamat;?></td>
                      <td><?=$namakontakpkn;?></td>
                      <td><?=$telepon;?></td>
                      <td><?=$bidang;?></td>
                      <td><?=$judul;?></td>
                      <td><?=$periode;?></td>
                      <td><?=$dosen;?></td>  
                    <td>
                      <a href="../../pages/pkn_admin/pkn-edit.php?id_pkn=<?php echo $data['id_pkn']; ?>">
                        <button type="button" class="btn btn-warning">
                          <i class="nav-icon fas fa-edit"></i>  
                        </button></a>
                          <button type="button" data-idpkn="<?= $data['id_pkn'] ?>" id="btn-hapus" class="btn btn-danger btn-idpkn" data-toggle="modal" data-target="#myModal">
                            <i class="nav-icon fas fa-trash"></i>
                          </button>
                          <button type="button" data-idpkn="<?= $data['id_pkn'] ?>" id="btn-pilihdosen" class="btn btn-success btn-idpkn" data-toggle="modal" data-target="#myModalDosen">
                            Pilih Dosen
                          </button>
                    </td>                                                         
                    </tr>
                    <?php
                    $no++;
                    };
                    ?>
                  </tbody>
                </table>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
          <!-- /.col -->
        </div>
        <!-- /.row -->
      </div>
      <!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
  <!-- /.control-sidebar -->
</div>
<!-- ./wrapper -->

<!-- The Modal -->
<div class="modal fade" id="myModal">
    <div class="modal-dialog">
        <div class="modal-content">

        <!-- Modal Header -->
        <div class="modal-header">
            <h4 class="modal-title">Hapus Data Praktek Kerja Nyata</h4>
            <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>

        <!-- Modal body -->
        <form method="post" id="form-hapus" action="../../pages/pkn/pkn-proses.php">
    <div class="modal-body">
        <input type="hidden" name="id_pkn" value="">
        <div class="form-group mb-3">
            <label for="pkn">Apakah Anda Yakin ?</label>
        </div>
        

        <!-- Tombol Submit -->
        <button type="submit" class="btn btn-simpan btn-danger" name="hapus">Ya</button>
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Tidak</button>
    </div>
        </form>

        </div>
    </div>
    </div>

        <script>
            document.querySelectorAll('.btn-idpkn').forEach(e=>{
                e.addEventListener('click',function(){
                    console.log(e)
                let id = e.getAttribute('data-idpkn')
                document.querySelector('#form-hapus').setAttribute('action','../../pages/pkn_admin/pkn-proses.php?id_pkn='+id)
                }) 
            })
        </script>

        <!-- The Modal Pilih Dosen-->
        <div class="modal fade" id="myModalDosen">
    <div class="modal-dialog">
        <div class="modal-content">

        <!-- Modal Header -->
        <div class="modal-header">
            <h4 class="modal-title">Pilih Dosen Pembimbing</h4>
            <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>

        <!-- Modal body -->
        <form method="post" id="form-pilihdosen" action="../../pages/pkn_admin/pkn-proses.php">
    <div class="modal-body">
        <input type="hidden" name="id_pkn" value="">
        
        <!-- Dosen Pembimbing -->
        <div class="form-group mb-3">
            <label for="dosen">Dosen Pembimbing</label>
            <select name="dosen" class="form-control" required>
                <option value="">-- Pilih Dosen --</option>
                <?php
                $query_dosen = mysqli_query($koneksi, "SELECT iddosen, nama FROM tb_dosen");
                while ($dosen = mysqli_fetch_array($query_dosen)) {
                    echo '<option value="'.$dosen['nama'].'">'.$dosen['nama'].'</option>';
                }
                ?>
            </select>
        </div>
        <!-- Tombol Submit -->
        <button type="submit" class="btn btn-simpan btn-success" name="pilihdosen">Simpan</button>
    </div>
        </form>

        </div>
    </div>
    </div>

        <script>
            document.querySelectorAll('.btn-idpkn').forEach(e=>{
                e.addEventListener('click',function(){
                    console.log(e)
                let id = e.getAttribute('data-idpkn')
                document.querySelector('#form-pilihdosen').setAttribute('action','../../pages/pkn_admin/pkn-proses.php?id_pkn='+id)
                }) 
            })
        </script>

<!-- jQuery -->
<script src="../../plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="../../plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- DataTables  & Plugins -->
<script src="../../plugins/datatables/jquery.dataTables.min.js"></script>
<script src="../../plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="../../plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="../../plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
<script src="../../plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
<script src="../../plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
<script src="../../plugins/jszip/jszip.min.js"></script>
<script src="../../plugins/pdfmake/pdfmake.min.js"></script>
<script src="../../plugins/pdfmake/vfs_fonts.js"></script>
<script src="../../plugins/datatables-buttons/js/buttons.html5.min.js"></script>
<script src="../../plugins/datatables-buttons/js/buttons.print.min.js"></script>
<script src="../../plugins/datatables-buttons/js/buttons.colVis.min.js"></script>
<!-- AdminLTE App -->
<script src="../../dist/js/adminlte.min.js"></script>
<!-- Page specific script -->
<script>
  $(function () {
    $("#example1").DataTable({
      "responsive": true, "lengthChange": false, "autoWidth": false,
      //"buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
    }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
    $('#example2').DataTable({
      "paging": true,
      "lengthChange": false,
      "searching": false,
      "ordering": true,
      "info": true,
      "autoWidth": false,
      "responsive": true,
    });
  });
</script>
</body>
</html>
