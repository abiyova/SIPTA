<?php 
include '../../koneksi.php';

if (isset($_POST['simpan'])) {
    $nip = $_POST['nip'];
    $nama = $_POST['nama'];

    if (empty($nip) || empty($nama)) {
        echo "
            <script>
                alert('Pastikan Anda Mengisi Semua Data');
                window.location = '../../pages/dosen/dosen-tambah.php';
            </script>
        ";
    } else {
        $sql = "INSERT INTO tb_dosen VALUES('', '$nip', '$nama')";
        if (mysqli_query($koneksi, $sql)) {
            echo "  
                <script>
                    alert('Data dosen Berhasil Ditambahkan');
                    window.location = '../../pages/dosen/dosen.php';
                </script>
            ";
        } else {
            echo "
                <script>
                    alert('Terjadi Kesalahan');
                    window.location = '../../pages/dosen/dosen-tambah.php';
                </script>
            ";
        }
    }
} elseif (isset($_POST['edit'])) {
    if (!isset($_POST['iddosen']) || empty($_POST['iddosen'])) {
        echo "
            <script>
                alert('ID dosen tidak ditemukan');
                window.location = '../../pages/dosen/dosen.php';
            </script>
        ";
        exit;
    }

    $id = $_POST['iddosen'];
    $nip = $_POST['nip'];
    $nama = $_POST['nama'];

    $sql = "UPDATE tb_dosen SET
            nip = '$nip', 
            nama = '$nama' 
            WHERE iddosen = $id";

    if (mysqli_query($koneksi, $sql)) {
        echo "
            <script>
                alert('Data Dosen Berhasil Diubah');
                window.location = '../../pages/dosen/dosen.php';
            </script>
        ";
    } else {
        echo "
            <script>
                alert('Terjadi Kesalahan');
                window.location = '../../pages/dosen/dosen-edit.php';
            </script>
        ";
    }
} elseif (isset($_POST['hapus'])) {
    if (!isset($_GET['iddosen']) || empty($_GET['iddosen'])) {
        echo "
            <script>
                alert('ID dosen tidak ditemukan');
                window.location = '../../pages/dosen/dosen.php';
            </script>
        ";
        exit;
    }

    $id = $_GET['iddosen'];

    $sql = "DELETE FROM tb_dosen WHERE iddosen = $id";

    if (mysqli_query($koneksi, $sql)) {
        echo "
            <script>
                alert('Data Dosen Berhasil Dihapus');
                window.location = '../../pages/dosen/dosen.php';
            </script>
        ";
    } else {
        echo "
            <script>
                alert('Data Dosen Gagal Dihapus');
                window.location = '../../pages/dosen/dosen.php';
            </script>
        ";
    }
} else {
    header('location: ../../pages/dosen/dosen.php');
}
?>
