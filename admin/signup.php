<?php
session_start();
require "../koneksi.php";

// Ambil data dari form
$nama     = $_POST['name'];        // <input name="name">
$password = $_POST['password'];    // <input name="password">
$email    = $_POST['email'];       // <input name="email">
$phone    = $_POST['phone'];       // <input name="phone">

// Validasi email sudah terdaftar
$cek = mysqli_query($conn, "SELECT * FROM User WHERE email='$email'");
if (mysqli_num_rows($cek) > 0) {
    echo "<script>alert('Email sudah digunakan!'); window.location.href='sign.php';</script>";
    exit;
}

// Hash password
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Simpan ke database dengan role 'admin'
$query = "INSERT INTO User (nama_lengkap, email, password, no_telepon, role)
          VALUES ('$nama', '$email', '$hashed_password', '$phone', 'admin')";

if (mysqli_query($conn, $query)) {
    echo "<script>alert('Registrasi berhasil sebagai admin!'); window.location.href='login.php';</script>";
} else {
    echo "Gagal registrasi: " . mysqli_error($conn);
}
?>
