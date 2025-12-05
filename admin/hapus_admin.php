<?php
require "../koneksi.php";

if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // amankan input

    // Cek apakah user dengan id tersebut ada
    $stmt = $conn->prepare("SELECT id_user FROM User WHERE id_user = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->close();

        // Hapus user
        $delete = $conn->prepare("DELETE FROM User WHERE id_user = ?");
        $delete->bind_param("i", $id);

        if ($delete->execute()) {
            $delete->close();
            header("Location: daftar_admin.php?msg=hapus_sukses");
            exit;
        } else {
            $delete->close();
            die("Gagal menghapus pengguna.");
        }
    } else {
        $stmt->close();
        die("Pengguna tidak ditemukan.");
    }
} else {
    die("ID pengguna tidak ditemukan.");
}
?>
