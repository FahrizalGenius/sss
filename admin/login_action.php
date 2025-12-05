<?php
session_start();
require "../koneksi.php";

// Ambil data dari form login
$email    = $_POST['email'];
$password = $_POST['password'];

// Cek data user berdasarkan email
$query = "SELECT * FROM User WHERE email = '$email'";
$result = mysqli_query($conn, $query);

// Cek apakah data ditemukan
if (mysqli_num_rows($result) == 1) {
    $data = mysqli_fetch_assoc($result);

    // Verifikasi password
    if (password_verify($password, $data['password'])) {
        // Simpan session
        $_SESSION['id_user'] = $data['id_user'];
        $_SESSION['nama'] = $data['nama_lengkap'];
        $_SESSION['role'] = $data['role'];

        // Redirect berdasarkan role
        if ($data['role'] == 'admin') {
            header("Location: admin.php");
        } else {
            header("Location: index.php");
        }
        exit;
    } else {
        echo "<script>alert('Password salah!'); window.location.href='login.php';</script>";
    }
} else {
    echo "<script>alert('Akun tidak ditemukan!'); window.location.href='login.php';</script>";
}
?>
