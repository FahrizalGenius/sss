<?php
session_start();
include 'koneksi.php';

if (isset($_POST['register'])) {
    $username       = trim(mysqli_real_escape_string($conn, $_POST['username']));
    $password       = $_POST['password'];
    $no_telepon     = trim(mysqli_real_escape_string($conn, $_POST['no_telepon']));
    $email          = trim(mysqli_real_escape_string($conn, $_POST['email']));
    $jenis_kelamin  = $_POST['jenis_kelamin'];
    $tanggal_lahir  = $_POST['tanggal_lahir'];

    // Validasi sederhana
    if (empty($username) || empty($password) || empty($no_telepon) || empty($email) || empty($jenis_kelamin) || empty($tanggal_lahir)) {
        echo "<script>alert('Semua field harus diisi!');</script>";
    } else {
        // Cek apakah email sudah ada
        $cek_email = mysqli_query($conn, "SELECT * FROM user WHERE email = '$email'");
        if (mysqli_num_rows($cek_email) > 0) {
            echo "<script>alert('Email sudah terdaftar! Gunakan email lain.');</script>";
        } else {
            // Hash password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Insert user baru
            $insert = mysqli_query($conn, "INSERT INTO user 
                (nama_lengkap, password, no_telepon, email, jenis_kelamin, tanggal_lahir, role) 
                VALUES 
                ('$username', '$hashed_password', '$no_telepon', '$email', '$jenis_kelamin', '$tanggal_lahir', 'customer')");

            if ($insert) {
                echo "<script>alert('Registrasi berhasil! Silakan login.'); window.location='login.php';</script>";
                exit;
            } else {
                echo "<script>alert('Registrasi gagal, coba lagi.');</script>";
            }
        }
    }
}
?>


<!DOCTYPE html>
<html lang="id">
<head>
    <!-- Head sama seperti yang kamu kirim sebelumnya -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enperor Online Store - Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        /* Style yang sama dengan yang kamu kirim */
        body { font-family: Arial, sans-serif; }
        .top-bar { background-color: #0d4c73; color: #fff; font-size: 14px; padding: 5px 20px; }
        .top-bar .social-icons i { margin-left: 10px; color: white; }
        .main-header { background-color: #0d4c73; padding: 10px 20px; }
        .container { margin-top: 7rem; }
        form { background-color: rgb(222, 220, 217); padding: 2rem; border-radius: 10px; box-shadow: 0px 8px 20px rgba(0, 0, 0, 0.1); }
        form label { font-weight: 600; color: #333; }
        form input { border-radius: 8px; padding: 10px; border: 2px solid orange; transition: all 0.3s ease; }
        form input:focus { border-color: darkorange; outline: none; box-shadow: 0px 0px 8px rgba(255, 140, 0, 0.5); }
        .btn-primary { background: linear-gradient(90deg, #6a11cb, #2575fc); border: none; border-radius: 20px; font-weight: bold; color: #fff; padding: 10px 20px; transition: all 0.3s ease; }
        .btn-primary:hover { background: linear-gradient(90deg, #2575fc, #6a11cb); transform: scale(1.05); }
        h2 {
            font-family: 'Poppins', sans-serif;
            font-size: 28px;
            font-weight: bold;
            text-transform: uppercase;
            text-align: center;
            letter-spacing: 1.5px;
            text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.3);
        }
    </style>
</head>
<body>

    <div class="top-bar d-flex justify-content-between">
        <div>Welcome to Enperor online store</div>
        <div class="social-icons">
            Follow us:
            <a href="#"><i class="fab fa-twitter"></i></a>
            <a href="#"><i class="fab fa-facebook-f"></i></a>
            <a href="#"><i class="fab fa-instagram"></i></a>
            <a href="#"><i class="fab fa-youtube"></i></a>
            <a href="#"><i class="fab fa-pinterest-p"></i></a>
        </div>
    </div>

    <div class="main-header d-flex align-items-center justify-content-center flex-wrap">
        <div class="d-flex align-items-center">
            <i class="fas fa-gamepad fa-2x text-white me-2"></i>
            <h3 class="text-white m-0 fw-bold">ENPEROR</h3>
        </div>
    </div>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <form method="POST" action="" class="p-3 border rounded">
                    <h2 class="text-center">Sign Up</h2>
                    <div class="mb-3">
                        <label for="username" class="form-label">Username:</label>
                        <input type="text" name="username" class="form-control" placeholder="masukkan nama anda" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password:</label>
                        <input type="password" name="password" class="form-control" placeholder="masukkan password anda" required>
                    </div>
                  <div class="mb-3">
                        <label for="no_telepon" class="form-label">No. Telepon:</label>
                        <input type="text" name="no_telepon" class="form-control" placeholder="masukkan no.telepon anda" required>
                    </div>
                    <div class="mb-3">
                        <label for="jenis_kelamin" class="form-label">Jenis Kelamin:</label>
                        <select name="jenis_kelamin" class="form-control" required>
                            <option value="">-- Pilih Jenis Kelamin --</option>
                            <option value="L">Laki-laki</option>
                            <option value="P">Perempuan</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="tanggal_lahir" class="form-label">Tanggal Lahir:</label>
                        <input type="date" name="tanggal_lahir" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email:</label>
                        <input type="email" name="email" class="form-control" placeholder="masukkan email anda" required>
                    </div>
                    <div class="mb-3" style="background-color: #FF983D;">
                        <button type="submit" name="register" class="btn w-100 text-white m-0 fw-bold">Registrasi</button>
                    </div>
                    <div class="text-center">
                        <p>Sudah punya akun? <a href="login.php">Sign In</a></p>
                    </div>
                </form>
            </div>
        </div>
    </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
