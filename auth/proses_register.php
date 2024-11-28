<?php
session_start();
include '../koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil data dari form
    $nim = $_POST['nim'];
    $nama = $_POST['nama'];
    $no_hp = $_POST['no_hp'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Hash password sebelum disimpan
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);  // Menggunakan password_hash untuk hash password

    // Periksa apakah NIM sudah ada
    $stmt = $koneksi->prepare("SELECT * FROM tb_mahasiswa WHERE nim = ?");
    $stmt->bind_param("s", $nim);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Jika NIM sudah terdaftar
        header("Location: register_mahasiswa.php?error=NIM sudah terdaftar");
        exit();
    } else {
        // Jika NIM belum terdaftar, lakukan insert data mahasiswa baru
        $stmt = $koneksi->prepare("INSERT INTO tb_mahasiswa (nim, nama, no_hp, email, password) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $nim, $nama, $no_hp, $email, $hashed_password);  // Simpan password yang telah di-hash
        if ($stmt->execute()) {
            header("Location: login.php?success=Registrasi berhasil, silakan login");
            exit();
        } else {
            header("Location: register_mahasiswa.php?error=Gagal registrasi");
            exit();
        }
    }
}
?>
