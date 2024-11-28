<?php 
include '../../koneksi.php';

if (isset($_POST['simpan'])) {
    $periode = $_POST['periode'];

    if (empty($periode)) {
        echo "
            <script>
                alert('Pastikan Anda Mengisi Semua Data');
                window.location = '../../pages/periode/periode.php';
            </script>
        ";
    } else {
        $sql = "INSERT INTO tb_periode VALUES('', '$periode')";
        if (mysqli_query($koneksi, $sql)) {
            echo "  
                <script>
                    alert('Data periode Berhasil Ditambahkan');
                    window.location = '../../pages/periode/periode.php';
                </script>
            ";
        } else {
            echo "
                <script>
                    alert('Terjadi Kesalahan');
                    window.location = '../../pages/periode/periode.php';
                </script>
            ";
        }
    }
} elseif (isset($_POST['edit'])) {
    if (!isset($_GET['id_periode']) || empty($_GET['id_periode'])) {
        echo "
            <script>
                alert('ID periode tidak ditemukan');
                window.location = '../../pages/periode/periode.php';
            </script>
        ";
        exit;
    }

    $id = $_GET['id_periode'];
    $periode = $_POST['periode'];

    $sql = "UPDATE tb_periode SET
            periode = '$periode'
            WHERE id_periode = $id";

    if (mysqli_query($koneksi, $sql)) {
        echo "
            <script>
                alert('Data periode Berhasil Diubah');
                window.location = '../../pages/periode/periode.php';
            </script>
        ";
    } else {
        echo "
            <script>
                alert('Terjadi Kesalahan');
                window.location = '../../pages/periode/periode.php';
            </script>
        ";
    }
} elseif (isset($_POST['hapus'])) {
    if (!isset($_GET['id_periode']) || empty($_GET['id_periode'])) {
        echo "
            <script>
                alert('ID periode tidak ditemukan');
                window.location = '../../pages/periode/periode.php';
            </script>
        ";
        exit;
    }

    $id = $_GET['id_periode'];

    $sql = "DELETE FROM tb_periode WHERE id_periode = $id";

    if (mysqli_query($koneksi, $sql)) {
        echo "
            <script>
                alert('Data periode Berhasil Dihapus');
                window.location = '../../pages/periode/periode.php';
            </script>
        ";
    } else {
        echo "
            <script>
                alert('Data periode Gagal Dihapus');
                window.location = '../../pages/periode/periode.php';
            </script>
        ";
    }
} else  {
    header('location: ../../pages/periode/periode.php');
}
?>
