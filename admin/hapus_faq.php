<?php
session_start();
require '../koneksi.php';

if (!isset($_GET['id'])) {
  header("Location: faq.php");
  exit();
}

$id = intval($_GET['id']);

// Cek apakah FAQ dengan ID tersebut ada
$cek = $conn->prepare("SELECT id_faq FROM FAQ WHERE id_faq = ?");
$cek->bind_param("i", $id);
$cek->execute();
$cek_result = $cek->get_result();

if ($cek_result->num_rows === 0) {
  echo "<script>alert('FAQ tidak ditemukan.'); window.location.href='faq.php';</script>";
  exit();
}

// Hapus data
$stmt = $conn->prepare("DELETE FROM FAQ WHERE id_faq = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
  echo "<script>alert('FAQ berhasil dihapus.'); window.location.href='faq.php';</script>";
} else {
  echo "<script>alert('Gagal menghapus FAQ.'); window.location.href='faq.php';</script>";
}
?>
