<?php
session_start();
include '../koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $role = $_POST['role'];

    if ($role === 'mahasiswa') {
        $stmt = $koneksi->prepare("SELECT * FROM tb_mahasiswa WHERE nim = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                $_SESSION['nim'] = $user['nim'];
                $_SESSION['role'] = 'mahasiswa';
                header("Location: ../pages/mahasiswa/index.php");
                exit();
            } else {
                header("Location: auth/login.php?error=Password salah");
                exit();
            }
        } else {
            header("Location: auth/login.php?error=Mahasiswa tidak ditemukan");
            exit();
        }
    } else if ($role === 'admin') {
        $stmt = $koneksi->prepare("SELECT * FROM tb_admin WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            if ($password === $user['password']) {
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = 'admin';
                header("Location: ../pages/admin/index.php");
                exit();
            } else {
                header("Location: auth/login.php?error=Password salah");
                exit();
            }
        } else {
            header("Location: auth/login.php?error=Admin tidak ditemukan");
            exit();
        }
    } else {
        header("Location: auth/login.php?error=Peran tidak valid");
        exit();
    }
}
