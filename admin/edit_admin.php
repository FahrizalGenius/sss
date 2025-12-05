<?php
require "../koneksi.php";

// Ambil data berdasarkan ID
if (!isset($_GET['id'])) {
  header("Location: kelola_user.php");
  exit;
}

$id = $_GET['id'];
$query = $conn->prepare("SELECT * FROM User WHERE id_user = ?");
$query->bind_param("i", $id);
$query->execute();
$result = $query->get_result();
$user = $result->fetch_assoc();

if (!$user) {
  echo "Data tidak ditemukan.";
  exit;
}

// Proses update data
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $nama = $_POST['nama'];
  $email = $_POST['email'];
  $telp = $_POST['telp'];
  $alamat = $_POST['alamat'];
  $gender = $_POST['gender'] == 'Laki-laki' ? 'L' : 'P';
  $role = $_POST['role'];

  $queryUpdate = $conn->prepare("UPDATE User SET nama_lengkap=?, email=?, no_telepon=?, alamat=?, jenis_kelamin=?, role=? WHERE id_user=?");
  $queryUpdate->bind_param("ssssssi", $nama, $email, $telp, $alamat, $gender, $role, $id);
  $queryUpdate->execute();

  echo "<script>alert('Data berhasil diperbarui!'); window.location.href = 'daftar_admin.php';</script>";
  exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <title>Edit Pengguna</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    body {
      background: #fff;
      min-height: 100vh;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      color: #333;
      padding: 20px;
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

    .card {
      max-width: 500px;
      margin: 0 auto;
      padding: 30px 35px;
      border-radius: 12px;
      box-shadow: 0 8px 24px rgb(0 0 0 / 0.1);
      background-color: #fff;
      animation: fadeInUp 0.6s ease forwards;
      opacity: 0;
      transform: translateY(30px);
    }

    @keyframes fadeInUp {
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    h4 {
      text-align: center;
      margin-bottom: 1.8rem;
      font-weight: 700;
      color: #4a148c;
      letter-spacing: 0.03em;
    }

    label {
      font-weight: 600;
      color: #555;
    }

    input[type="text"],
    input[type="email"],
    select {
      border: 1.8px solid #ccc;
      border-radius: 8px;
      padding: 10px 15px;
      font-size: 1rem;
      transition: border-color 0.3s ease;
      width: 100%;
    }

    input[type="text"]:focus,
    input[type="email"]:focus,
    select:focus {
      border-color: #764ba2;
      outline: none;
      box-shadow: 0 0 8px #764ba2aa;
    }

    .form-check-label {
      cursor: pointer;
      user-select: none;
      font-weight: 500;
    }

    .form-check-input {
      cursor: pointer;
      transition: transform 0.2s ease;
    }

    .form-check-input:checked {
      transform: scale(1.3);
      accent-color: #764ba2;
    }

    button.btn-primary {
      background: linear-gradient(90deg, #764ba2, #4a148c);
      border: none;
      font-weight: 700;
      letter-spacing: 1px;
      padding: 12px 0;
      transition: background 0.4s ease;
      border-radius: 50px;
      box-shadow: 0 6px 14px #764ba2aa;
      width: 100%;
      font-size: 1.1rem;
    }

    button.btn-primary:hover {
      background: linear-gradient(90deg, #4a148c, #764ba2);
      box-shadow: 0 10px 25px #4a148cbb;
    }

    a.btn-secondary {
      margin-top: 12px;
      width: 100%;
      display: block;
      text-align: center;
      border-radius: 50px;
      background-color: #888;
      color: #fff !important;
      padding: 10px 0;
      font-weight: 600;
      transition: background-color 0.3s ease;
      font-size: 1rem;
      text-decoration: none;
    }

    a.btn-secondary:hover {
      background-color: #555;
      text-decoration: none;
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

<div class="card shadow-sm">
  <h4>Edit Data Pengguna</h4>
  <form method="post" autocomplete="off" novalidate>
    <div class="mb-3">
      <label for="nama" class="form-label">Nama Lengkap</label>
      <input id="nama" type="text" class="form-control" name="nama" value="<?= htmlspecialchars($user['nama_lengkap']) ?>" required />
    </div>
    <div class="mb-3">
      <label for="email" class="form-label">Email</label>
      <input id="email" type="email" class="form-control" name="email" value="<?= htmlspecialchars($user['email']) ?>" required />
    </div>
    <div class="mb-3">
      <label for="telp" class="form-label">No Telepon</label>
      <input id="telp" type="text" class="form-control" name="telp" value="<?= htmlspecialchars($user['no_telepon']) ?>" required />
    </div>
    <div class="mb-3">
      <label for="alamat" class="form-label">Alamat</label>
      <input id="alamat" type="text" class="form-control" name="alamat" value="<?= htmlspecialchars($user['alamat']) ?>" required />
    </div>
    <div class="mb-3">
      <label class="form-label">Jenis Kelamin</label><br />
      <div class="form-check form-check-inline">
        <input class="form-check-input" type="radio" id="genderL" name="gender" value="Laki-laki" <?= $user['jenis_kelamin'] === 'L' ? 'checked' : '' ?> required />
        <label class="form-check-label" for="genderL">Laki-laki</label>
      </div>
      <div class="form-check form-check-inline">
        <input class="form-check-input" type="radio" id="genderP" name="gender" value="Perempuan" <?= $user['jenis_kelamin'] === 'P' ? 'checked' : '' ?> required />
        <label class="form-check-label" for="genderP">Perempuan</label>
      </div>
    </div>
    <div class="mb-4">
      <label for="role" class="form-label">Role</label>
      <select id="role" class="form-select" name="role" required>
        <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
        <option value="customer" <?= $user['role'] === 'customer' ? 'selected' : '' ?>>Customer</option>
      </select>
    </div>
    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
    <a href="daftar_admin.php" class="btn btn-secondary">Kembali</a>
  </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
