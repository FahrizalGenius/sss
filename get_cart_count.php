<?php
session_start();
require 'koneksi.php';

$response = ['count' => 0];

if (isset($_SESSION['user_id'])) {
    $id_user = $_SESSION['user_id'];
    
    // Hitung jumlah baris/produk unik, bukan total quantity
    $stmt = $conn->prepare("SELECT COUNT(*) FROM keranjang WHERE id_user = ?");
    $stmt->bind_param("i", $id_user);
    $stmt->execute();
    $stmt->bind_result($count);
    $stmt->fetch();
    $stmt->close();

    $response['count'] = $count;
}

header('Content-Type: application/json');
echo json_encode($response);
