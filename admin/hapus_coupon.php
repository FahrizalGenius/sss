<?php
require '../koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $stmt = $conn->prepare("DELETE FROM Coupon_Code WHERE id_coupon = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: coupon.php?msg=deleted");
        exit;
    } else {
        echo "Error: " . $stmt->error;
    }
} else {
    header("Location: list_coupon.php");
    exit;
}
