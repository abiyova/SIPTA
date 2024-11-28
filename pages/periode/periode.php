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
            <a href="../../pages/skripsi_admin/skripsi.php" class="nav-link">
              <i class="nav-icon fas fa-book"></i>
              <p>
                Tugas Akhir
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="../../pages/pkn_admin/pkn.php" class="nav-link">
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
        </ul>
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
            <h1>Data Periode</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Periode</li>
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
                <button type="button" id="btn-tambah" class="btn btn-primary" data-toggle="modal" data-target="#myModalTambah">
                    Tambah Data
                </button>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <table id="example1" class="table table-bordered table-striped">
                  <thead>
                  <tr>
                    <th>No</th>
                    <th>Periode</th>
                    <th>Action</th>
                  </tr>
                  </thead>
                  <tbody>
                    <?php
                    include '../../koneksi.php';
                    $semuadosen = mysqli_query($koneksi,"select * from tb_periode");
                    $no = 1;
                    while($data = mysqli_fetch_array($semuadosen)){
                        $periode = $data['periode'];
                    ?>
                    <tr>
                        <td><?=$no;?></td>
                        <td><?=$periode;?></td>
                        <td>
                            <button type="button" data-idperiode="<?= $data['id_periode'] ?>" class="btn btn-warning btn-idperiode" data-toggle="modal" data-target="#myModalEdit">
                            <i class="nav-icon fas fa-edit"></i>
                            </button>
                            <button type="button" data-idperiode="<?= $data['id_periode'] ?>" id="btn-hapus" class="btn btn-danger btn-idperiode" data-toggle="modal" data-target="#myModalHapus">
                            <i class="nav-icon fas fa-trash"></i>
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


<!-- The Modal for Tambah Periode -->
<div class="modal fade" id="myModalTambah" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">

      <!-- Modal Header -->
      <div class="modal-header">
        <h5 class="modal-title" id="myModalLabel">Tambah Data Periode</h5>        
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
        
      </div>

      <!-- Modal Body -->
      <form method="post" action="../../pages/periode/periode-proses.php">
        <div class="modal-body">
          <div class="form-group">
            <label for="periode">Periode</label>
            <input type="text" class="form-control" id="periode" name="periode" required>
          </div>
          <h10 class="modal-title" id="myModalLabel">*Pastikan penulisan periode sudah benar</h10>
        </div>

        <!-- Modal Footer with Submit Button -->
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
          <button type="submit" class="btn btn-primary" name="simpan">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>


<!-- The Modal for Edit Periode -->
<div class="modal fade" id="myModalEdit" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">

      <!-- Modal Header -->
      <div class="modal-header">
        <h5 class="modal-title" id="myModalLabel">Edit Data Periode</h5>        
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
        
      </div>

      <!-- Modal Body -->
      <form method="post" id="form-edit" action="../../pages/periode/periode-proses.php">
        <div class="modal-body">
          <div class="form-group">
            <label for="periode">Periode</label>
            <!-- Input untuk edit data periode -->
            <input class="form-control" type="text" name="periode" id="edit-periode" placeholder="Periode" required/>
            <!-- <input class="form-control input" type="text" name="periode" id="periode" placeholder="Periode" value="<?php echo $data['periode'] ?>"/> -->
            <input type="hidden" name="id_periode" value="">
          </div>
          <h10 class="modal-title" id="myModalLabel">*Pastikan penulisan periode sudah benar</h10>
        </div>

        <!-- Modal Footer with Submit Button -->
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
          <button type="submit" class="btn btn-primary" name="edit">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>





<!-- The Modal Delete Periode-->
<div class="modal fade" id="myModalHapus">
    <div class="modal-dialog">
        <div class="modal-content">

        <!-- Modal Header -->
        <div class="modal-header">
            <h4 class="modal-title">Hapus Data Periode</h4>
            <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>

        <!-- Modal body -->
        <form method="post" id="form-hapus" action="../../pages/periode/periode-proses.php">
    <div class="modal-body">
        <input type="hidden" name="id_periode" value="">
        <div class="form-group mb-3">
            <label for="dosen">Apakah Anda Yakin ?</label>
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
            document.querySelectorAll('.btn-idperiode').forEach(e=>{
                e.addEventListener('click',function(){
                    console.log(e)
                let id = e.getAttribute('data-idperiode')
                document.querySelector('#form-hapus, #form-edit').setAttribute('action','../../pages/periode/periode-proses.php?id_periode='+id)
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
