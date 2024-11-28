<?php 
include '../../koneksi.php';

if (isset($_POST['simpan'])) {
    $nim = $_POST['nim'];
    $nama = $_POST['nama'];
    $judul = $_POST['judul'];
    $periode = $_POST['periode'];
    $dosen1 = $_POST['dosen1'];
    $dosen2 = $_POST['dosen2'];

    if (empty($nim) || empty($nama) || empty($judul) || empty($periode)) {
        echo "
            <script>
                alert('Pastikan Anda Mengisi Semua Data');
                window.location = '../../pages/skripsi_mahasiswa/skripsi-tambah.php';
            </script>
        ";
    } else {
        $sql = "INSERT INTO tb_skripsi (nim, nama, judul, periode, dosen1, dosen2) VALUES ('$nim', '$nama', '$judul', '$periode', '$dosen1', '$dosen2')";
        if (mysqli_query($koneksi, $sql)) {
            echo "  
                <script>
                    alert('Data skripsi Berhasil Ditambahkan');
                    window.location = '../../pages/skripsi_mahasiswa/skripsi.php';
                </script>
            ";
        } else {
            echo "
                <script>
                    alert('Terjadi Kesalahan');
                    window.location = '../../pages/skripsi_mahasiswa/skripsi-tambah.php';
                </script>
            ";
        }
    }
} elseif (isset($_POST['edit'])) {
    if (!isset($_POST['id_skripsi']) || empty($_POST['id_skripsi'])) {
        echo "
            <script>
                alert('ID Skripsi tidak ditemukan');
                window.location = '../../pages/skripsi_mahasiswa/skripsi.php';
            </script>
        ";
        exit;
    }

    $id = $_POST['id_skripsi'];
    $nim = $_POST['nim'];
    $nama = $_POST['nama'];
    $judul = $_POST['judul'];
    $periode = $_POST['periode'];

    $sql = "UPDATE tb_skripsi SET
            nim = '$nim', 
            nama = '$nama', 
            judul = '$judul', 
            periode = '$periode' 
            WHERE id_skripsi = $id";

    if (mysqli_query($koneksi, $sql)) {
        echo "
            <script>
                alert('Data Skripsi Berhasil Diubah');
                window.location = '../../pages/skripsi_mahasiswa/skripsi.php';
            </script>
        ";
    } else {
        echo "
            <script>
                alert('Terjadi Kesalahan');
                window.location = '../../pages/skripsi_mahasiswa/skripsi-edit.php';
            </script>
        ";
    }
} elseif (isset($_POST['pilihdosen'])) {
    if (!isset($_GET['id_skripsi']) || empty($_GET['id_skripsi'])) {
        echo "
            <script>
                alert('ID Skripsi tidak ditemukan');
                window.location = '../../pages/skripsi_mahasiswa/skripsi.php';
            </script>
        ";
        exit;
    }

    $id = $_GET['id_skripsi'];
    $dosen1 = $_POST['dosen1'];
    $dosen2 = $_POST['dosen2'];

    $sql = "UPDATE tb_skripsi SET dosen1 = '$dosen1',dosen2 = '$dosen2' WHERE id_skripsi = '$id'";

    if (mysqli_query($koneksi, $sql)) {
        echo "
            <script>
                alert('Dosen Berhasil Ditambahkan');
                window.location = '../../pages/skripsi_mahasiswa/skripsi.php';
            </script>
        ";
    } else {
        echo "
            <script>
                alert('Terjadi Kesalahan');
                window.location = '../../pages/skripsi_mahasiswa/skripsi.php';
            </script>
        ";
    }
} elseif (isset($_POST['hapus'])) {
    if (!isset($_GET['id_skripsi']) || empty($_GET['id_skripsi'])) {
        echo "
            <script>
                alert('ID skripsi tidak ditemukan');
                window.location = '../../pages/skripsi_mahasiswa/skripsi.php';
            </script>
        ";
        exit;
    }

    $id = $_GET['id_skripsi'];

    $sql = "DELETE FROM tb_skripsi WHERE id_skripsi = $id";

    if (mysqli_query($koneksi, $sql)) {
        echo "
            <script>
                alert('Data skripsi Berhasil Dihapus');
                window.location = '../../pages/skripsi_mahasiswa/skripsi.php';
            </script>
        ";
    } else {
        echo "
            <script>
                alert('Data skripsi Gagal Dihapus');
                window.location = '../../pages/skripsi_mahasiswa/skripsi.php';
            </script>
        ";
    }
} else {
    header('location: ../../pages/skripsi_mahasiswa/skripsi.php');
}
?>