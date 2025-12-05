<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Silakan login terlebih dahulu.'); window.location.href='login.php';</script>";
    exit;
}

$id_user = (int) $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_wishlist = filter_input(INPUT_POST, 'id_wishlist', FILTER_VALIDATE_INT);

    if (!$id_wishlist) {
        echo "<script>alert('ID wishlist tidak valid.'); window.location.href='wishlist.php';</script>";
        exit;
    }

    // Pastikan item wishlist memang milik user
    $query = "SELECT id_wishlist FROM wishlist WHERE id_wishlist = ? AND id_user = ?";
    $stmt = $conn->prepare($query);
    if (!$stmt) {
        echo "<script>alert('Gagal menyiapkan query.'); window.location.href='wishlist.php';</script>";
        exit;
    }

    $stmt->bind_param('ii', $id_wishlist, $id_user);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        echo "<script>alert('Item wishlist tidak ditemukan atau bukan milik Anda.'); window.location.href='wishlist.php';</script>";
        exit;
    }

    // Lanjutkan hapus
    $delete = "DELETE FROM wishlist WHERE id_wishlist = ?";
    $stmt_del = $conn->prepare($delete);
    if (!$stmt_del) {
        echo "<script>alert('Gagal menyiapkan query hapus.'); window.location.href='wishlist.php';</script>";
        exit;
    }

    $stmt_del->bind_param('i', $id_wishlist);

    if ($stmt_del->execute()) {
        echo "<script>alert('Item berhasil dihapus dari wishlist.'); window.location.href='wishlist.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus item wishlist. Silakan coba lagi.'); window.location.href='wishlist.php';</script>";
    }

} else {
    header('Location: wishlist.php');
    exit;
}
