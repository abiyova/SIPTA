<?php 
include '../../koneksi.php';

if (isset($_POST['simpan'])) {
    $nim = $_POST['nim'];
    $nama = $_POST['nama'];
    $tglmulai = $_POST['tglmulai'];
    $tglselesai = $_POST['tglselesai'];
    $instansi = $_POST['instansi'];
    $alamat = $_POST['alamat'];
    $namakontakpkn = $_POST['namakontakpkn'];
    $telepon = $_POST['telepon'];
    $bidang = $_POST['bidang'];
    $judul = $_POST['judul'];
    $periode = $_POST['periode'];
    $dosen = $_POST['dosen'];

    if (empty($nim) || empty($nama) || empty($tglmulai) || empty($tglselesai) || empty($instansi) || empty($alamat) || empty($namakontakpkn) || empty($telepon) || empty($bidang) || empty($judul) || empty($periode)) {
        echo "
            <script>
                alert('Pastikan Anda Mengisi Semua Data');
                window.location = '../../pages/pkn_mahasiswa/pkn-tambah.php';
            </script>
        ";
    } else {
        $sql = "INSERT INTO tb_pkn (nim, nama, tglmulai, tglselesai, instansi, alamat, namakontakpkn, telepon, bidang, judul, periode) VALUES('$nim', '$nama', '$tglmulai', '$tglselesai', '$instansi', '$alamat', '$namakontakpkn', '$telepon', '$bidang', '$judul', '$periode')";
        if (mysqli_query($koneksi, $sql)) {
            echo "  
                <script>
                    alert('Data PKN Berhasil Ditambahkan');
                    window.location = '../../pages/pkn_mahasiswa/pkn.php';
                </script>
            ";
        } else {
            echo "
                <script>
                    alert('Terjadi Kesalahan');
                    window.location = '../../pages/pkn_mahasiswa/pkn-tambah.php';
                </script>
            ";
        }
    }
} elseif (isset($_POST['edit'])) {
    if (!isset($_POST['id_pkn']) || empty($_POST['id_pkn'])) {
        echo "
            <script>
                alert('ID PKN tidak ditemukan');
                window.location = '../../pages/pkn_mahasiswa/pkn.php';
            </script>
        ";
        exit;
    }

    $id = $_POST['id_pkn'];
    $nim = $_POST['nim'];
    $nama = $_POST['nama'];
    $tglmulai = $_POST['tglmulai'];
    $tglselesai = $_POST['tglselesai'];
    $instansi = $_POST['instansi'];
    $alamat = $_POST['alamat'];
    $namakontakpkn = $_POST['namakontakpkn'];
    $telepon = $_POST['telepon'];
    $bidang = $_POST['bidang'];
    $judul = $_POST['judul'];
    $periode = $_POST['periode'];
    $dosen = $_POST['dosen'];

    $sql = "UPDATE tb_pkn SET
            nim = '$nim', 
            nama = '$nama', 
            tglmulai = '$tglmulai', 
            tglselesai = '$tglselesai', 
            instansi = '$instansi', 
            alamat = '$alamat', 
            namakontakpkn = '$namakontakpkn', 
            telepon = '$telepon', 
            judul = '$judul', 
            periode = '$periode' 
            WHERE id_pkn = $id";

    if (mysqli_query($koneksi, $sql)) {
        echo "
            <script>
                alert('Data PKN Berhasil Diubah');
                window.location = '../../pages/pkn_mahasiswa/pkn.php';
            </script>
        ";
    } else {
        echo "
            <script>
                alert('Terjadi Kesalahan');
                window.location = '../../pages/pkn_mahasiswa/pkn-edit.php';
            </script>
        ";
    }
} elseif (isset($_POST['pilihdosen'])) {
    if (!isset($_GET ['id_pkn']) || empty($_GET ['id_pkn'])) {
        echo "
            <script>
                alert('ID PKN tidak ditemukan');
                window.location = '../../pages/pkn_mahasiswa/pkn.php';
            </script>
        ";
        exit;
    }

    $id = $_GET ['id_pkn'];
    $dosen = $_POST['dosen'];

    $sql = "UPDATE tb_pkn SET dosen = '$dosen' WHERE id_pkn = '$id'";

    if (mysqli_query($koneksi, $sql)) {
        echo "
            <script>
                alert('Dosen Berhasil Ditambahkan');
                window.location = '../../pages/pkn_mahasiswa/pkn.php';
            </script>
        ";
    } else {
        echo "
            <script>
                alert('Terjadi Kesalahan');
                window.location = '../../pages/pkn_mahasiswa/pkn.php';
            </script>
        ";
    }
} elseif (isset($_POST['hapus'])) {
    if (!isset($_GET['id_pkn']) || empty($_GET['id_pkn'])) {
        echo "
            <script>
                alert('ID PKN tidak ditemukan');
                window.location = '../../pages/pkn_mahasiswa/pkn.php';
            </script>
        ";
        exit;
    }

    $id = $_GET['id_pkn'];

    $sql = "DELETE FROM tb_pkn WHERE id_pkn = $id";

    if (mysqli_query($koneksi, $sql)) {
        echo "
            <script>
                alert('Data PKN Berhasil Dihapus');
                window.location = '../../pages/pkn_mahasiswa/pkn.php';
            </script>
        ";
    } else {
        echo "
            <script>
                alert('Data PKN Gagal Dihapus');
                window.location = '../../pages/pkn_mahasiswa/pkn.php';
            </script>
        ";
    }
} else {
    header('location: ../../pages/pkn_mahasiswa/pkn.php');
}
?>
