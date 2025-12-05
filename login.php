<?php
session_start();
include 'koneksi.php';

$error = ''; // Untuk menampung pesan error

if (isset($_POST['login'])) {
    $email = trim($_POST['username']); // input email, meskipun nama input = username
    $password = $_POST['password'];

    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $stmt = $conn->prepare("SELECT * FROM user WHERE email = ? AND role = 'customer' LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $data = $result->fetch_assoc();

            if (password_verify($password, $data['password'])) {
                // ✅ Set session yang konsisten dengan navbar
                $_SESSION['user_id'] = $data['id_user'];
                $_SESSION['user_email'] = $data['email'];
                $_SESSION['user_nama'] = $data['nama_lengkap'];
                $_SESSION['role'] = $data['role'];

                header("Location: beranda.php");
                exit;
            } else {
                $error = "Password salah.";
            }
        } else {
            $error = "Email tidak ditemukan atau akun bukan customer.";
        }

        $stmt->close();
    } else {
        $error = "Format email tidak valid.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Enperor Online Store - Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />
    <style>
        body { font-family: Arial, sans-serif; background: #f7f7f7; }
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
        h2 { font-family: 'Poppins', sans-serif; font-size: 28px; font-weight: bold; text-transform: uppercase; text-align: center; letter-spacing: 1.5px; text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.3); }
        .error-message { background-color: #f8d7da; color: #842029; border-radius: 8px; padding: 10px 15px; margin-bottom: 1rem; border: 1px solid #f5c2c7; text-align: center; font-weight: 600; }
    </style>
</head>
<body>

<!-- Top Bar -->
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

<!-- Header -->
<div class="main-header d-flex align-items-center justify-content-center flex-wrap">
    <div class="d-flex align-items-center">
        <i class="fas fa-gamepad fa-2x text-white me-2"></i>
        <h3 class="text-white m-0 fw-bold">ENPEROR</h3>
    </div>
</div>

<!-- Login Form -->
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <form method="POST" action="" class="p-3 border rounded">
                <h2 class="text-center">LOGIN</h2>

                <?php if ($error): ?>
                    <div class="error-message"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>

                <div class="mb-3">
                    <label for="username" class="form-label">Email:</label>
                    <input type="email" name="username" id="username" class="form-control" placeholder="Masukkan email anda" required value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '' ?>">
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password:</label>
                    <input type="password" name="password" id="password" class="form-control" placeholder="Masukkan password anda" required>
                </div>
                <div class="mb-3" style="background-color: #FF983D;">
                    <button type="submit" name="login" class="btn w-100 text-white m-0 fw-bold">LOGIN</button>
                </div>
                <div class="text-center">
                    <p>Belum punya akun? <a href="register.php">Daftar sekarang</a></p>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
