<?php
session_start();
require "../koneksi.php";

// Pastikan ID produk tersedia di parameter URL
if (isset($_GET['id'])) {
    $id_produk = $_GET['id'];

    // Ambil nama file gambar untuk dihapus dari folder
    $result = mysqli_query($conn, "SELECT gambar FROM Produk WHERE id_produk = '$id_produk'");
    $data = mysqli_fetch_assoc($result);
    $gambar = $data['gambar'];

    // Hapus file gambar jika ada
    if ($gambar && file_exists("../img/$gambar")) {
        unlink("../img/$gambar");
    }

    // Hapus data dari tabel Spesifikasi_Produk terlebih dahulu karena ada foreign key
    mysqli_query($conn, "DELETE FROM Spesifikasi_Produk WHERE id_produk = '$id_produk'");

    // Hapus data dari tabel Produk
    mysqli_query($conn, "DELETE FROM Produk WHERE id_produk = '$id_produk'");

    echo "<script>alert('Produk berhasil dihapus!'); window.location='daftar_produk.php';</script>";
} else {
    echo "<script>alert('ID produk tidak ditemukan.'); window.location='daftar_produk.php';</script>";
}
