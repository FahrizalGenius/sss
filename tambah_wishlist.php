<?php
session_start();
include 'koneksi.php';

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Silakan login terlebih dahulu!'); window.location.href='login.php';</script>";
    exit;
}

$id_user   = $_SESSION['user_id'];
$id_produk = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Validasi id_produk
if ($id_produk <= 0) {
    echo "<script>alert('ID produk tidak valid.'); window.history.back();</script>";
    exit;
}

// Cek apakah produk sudah ada di wishlist user
$cek = mysqli_query($conn, "SELECT * FROM wishlist WHERE id_user = $id_user AND id_produk = $id_produk");
if (mysqli_num_rows($cek) > 0) {
    echo "<script>alert('Produk sudah ada di wishlist.'); window.history.back();</script>";
    exit;
}

// Insert ke wishlist
$simpan = mysqli_query($conn, "INSERT INTO wishlist (id_user, id_produk) VALUES ($id_user, $id_produk)");

if ($simpan) {
    echo "<script>alert('Produk berhasil ditambahkan ke wishlist!'); window.history.back();</script>";
} else {
    echo "<script>alert('Gagal menambahkan produk ke wishlist.'); window.history.back();</script>";
}
?>
