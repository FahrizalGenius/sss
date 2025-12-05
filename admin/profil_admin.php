<?php
session_start();
require '../koneksi.php';

// Ambil id_user dari session (fallback ke 1 jika belum login)
$id_user = $_SESSION['id_user'] ?? 1;

// Ambil data user dari database
$query = $conn->prepare("SELECT * FROM User WHERE id_user = ?");
$query->bind_param("i", $id_user);
$query->execute();
$result = $query->get_result();

if ($result->num_rows > 0) {
  $data = $result->fetch_assoc();
  $nama = $data['nama_lengkap'];
  $email = $data['email'];
  $alamat = $data['alamat'];
  $no_telepon = $data['no_telepon'];
  $jenis_kelamin = $data['jenis_kelamin'] === 'L' ? 'Laki-laki' : 'Perempuan';
  $role = $data['role'];
  $password = $data['password'];

  // Ambil foto dari folder img jika tersedia, atau gunakan foto default
  $foto = (!empty($data['foto']) && file_exists('../img/' . $data['foto']))
          ? '../img/' . $data['foto']
          : 'https://i.pinimg.com/originals/32/0f/5b/320f5b3851d1b654f9693dcfdc0ce59e.jpg';
} else {
  die("User tidak ditemukan.");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <title>Profil Pengguna</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" />
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <!-- Animate.css -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />

  <style>
    body {
      background: linear-gradient(to right, #dfe9f3, #ffffff);
      font-family: 'Segoe UI', sans-serif;
    }
    .profile-container {
      max-width: 650px;
      margin: 60px auto;
      text-align: center;
      background-color: #fff;
      padding: 40px;
      border-radius: 16px;
      box-shadow: 0 20px 50px rgba(0,0,0,0.1);
      animation: fadeInUp 1s ease;
    }
    .profile-img {
      width: 160px;
      height: 160px;
      border-radius: 50%;
      object-fit: cover;
      border: 4px solid #3F48CC;
      margin-bottom: 20px;
    }
    .badge-role {
      background-color: #3F48CC;
      color: white;
      padding: 6px 20px;
      border-radius: 20px;
      font-weight: bold;
      margin-bottom: 20px;
      display: inline-block;
      animation: fadeIn 2s;
      text-transform: uppercase;
    }
    .info-box {
      background-color: #f1f1f1;
      padding: 25px;
      border-radius: 12px;
      margin-top: 25px;
      text-align: left;
      animation: fadeIn 1.5s;
    }
    .info-box p {
      font-weight: bold;
      margin-bottom: 14px;
    }
    .info-box span {
      font-weight: normal;
      float: right;
    }
    .password-field {
      position: relative;
      display: flex;
      align-items: center;
      justify-content: space-between;
    }
    .password-text {
      font-weight: normal;
    }
    .eye-toggle {
      background: none;
      border: none;
      font-size: 1.2rem;
      cursor: pointer;
      color: #555;
    }
    .btn-edit {
      background-color: #4CD137;
      color: white;
      font-weight: bold;
      padding: 10px 30px;
      border: none;
      border-radius: 10px;
      margin-top: 30px;
      transition: all 0.3s ease;
      display: inline-block;
    }
    .btn-edit:hover {
      background-color: #44bd32;
      transform: scale(1.05);
      text-decoration: none;
      color: white;
    }
     .navbar {
      background-color: #3F48CC;
    }

    .navbar-brand, .nav-link, .dropdown-item {
      color: white !important;
    }

    .navbar-brand i {
      margin-right: 8px;
    }

    .dropdown-menu {
      border-radius: 12px;
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
      padding: 10px 0;
    }

    .dropdown-item {
      font-size: 14px;
      display: flex;
      align-items: center;
    }

    .dropdown-item i {
      width: 20px;
      text-align: center;
      margin-right: 8px;
    }

    .dropdown-item span {
      color: #000;
    }
  </style>
</head>
<body>

<!-- Navbar Start -->
  <nav class="navbar navbar-expand-lg navbar-dark px-4">
    <a class="navbar-brand fw-bold me-auto" href="#"><i class="bi bi-controller"></i> ENPEROR</a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse justify-content-end" id="navbarNavDropdown">
      <ul class="navbar-nav mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" href="admin.php"><i class="bi bi-house"></i> HOME</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="daftar_kategori.php"><i class="bi bi-list"></i> KATEGORI</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="daftar_produk.php"><i class="bi bi-box"></i> PRODUK</a>
        </li>

        <!-- Dropdown User -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="daftar_admin.php" role="button" data-bs-toggle="dropdown">
            <i class="bi bi-person-circle me-1"></i> USER
          </a>
          <ul class="dropdown-menu dropdown-menu-end bg-white text-dark">
            <li><a class="dropdown-item" href="brand.php"><i class="bi bi-layers text-dark"></i><span> Brand</span></a></li>
            <li><a class="dropdown-item" href="coupon.php"><i class="bi bi-ticket-perforated text-dark"></i><span> Coupon Code</span></a></li>
            <li><a class="dropdown-item" href="transaksi.php"><i class="bi bi-receipt text-dark"></i><span> Transaksi</span></a></li>
            <li><a class="dropdown-item" href="pengiriman.php"><i class="bi bi-truck text-dark"></i><span> Pengiriman</span></a></li>
            <li><a class="dropdown-item" href="profil_admin.php"><i class="bi bi-person text-dark"></i><span> My Account</span></a></li>
            <li><a class="dropdown-item" href="faq.php"><i class="bi bi-question-circle text-dark"></i><span> Faq</span></a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="logout.php"><i class="bi bi-box-arrow-right text-dark"></i><span> Log Out</span></a></li>
          </ul>
        </li>
      </ul>
    </div>
  </nav>
  <!-- Navbar End -->

<div class="profile-container animate__animated animate__fadeInUp">
  <h4 class="fw-bold mb-4">PROFIL <?= strtoupper($role) ?></h4>
  <img src="<?= htmlspecialchars($foto) ?>" alt="Foto User" class="profile-img" />
  <div class="badge-role"><?= htmlspecialchars($role) ?></div>

  <div class="info-box">
    <p>Nama Lengkap <span><?= htmlspecialchars($nama) ?></span></p>
    <p>Email <span><?= htmlspecialchars($email) ?></span></p>
    <p>No. Telepon <span><?= htmlspecialchars($no_telepon) ?></span></p>
    <p>Jenis Kelamin <span><?= htmlspecialchars($jenis_kelamin) ?></span></p>
    <p>Alamat <span><?= htmlspecialchars($alamat) ?></span></p>

    <p>Password 
      <span class="password-field">
        <span id="password-text" class="password-text">************</span>
        <button type="button" class="eye-toggle" onclick="togglePassword()">
          <i id="eye-icon" class="bi bi-eye-fill"></i>
        </button>
      </span>
    </p>

    <div class="text-center">
      <a href="edit_profil.php" class="btn btn-edit">EDIT PROFILE</a>
    </div>
  </div>
</div>

<script>
  let isVisible = false;
  const passwordText = document.getElementById('password-text');
  const eyeIcon = document.getElementById('eye-icon');

  function togglePassword() {
    if (isVisible) {
      passwordText.textContent = '************';
      eyeIcon.classList.remove('bi-eye-slash-fill');
      eyeIcon.classList.add('bi-eye-fill');
    } else {
      passwordText.textContent = '<?= htmlspecialchars($password) ?>';
      eyeIcon.classList.remove('bi-eye-fill');
      eyeIcon.classList.add('bi-eye-slash-fill');
    }
    isVisible = !isVisible;
  }
</script>
</body>
</html>
