<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Silakan login terlebih dahulu.'); window.location.href='login.php';</script>";
    exit;
}

$id_user = (int) $_SESSION['user_id'];
$query = "SELECT * FROM user WHERE id_user = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $id_user);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "User tidak ditemukan.";
    exit();
}

$user = $result->fetch_assoc();

// Cek apakah foto ada
$foto_path = 'img/' . $user['foto'];
$foto_exist = !empty($user['foto']) && file_exists($foto_path);
$final_foto = $foto_exist ? $foto_path . '?v=' . time() : 'img/default-profile.png';
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Profil Saya</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f7f7f7;
    }

    .profile-card {
      max-width: 430px;
      margin: auto;
    }

    .profile-img {
      width: 140px;
      height: 140px;
      object-fit: cover;
      border-radius: 50%;
      border: 4px solid #fff;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      margin-top: -70px;
      background-color: #fff;
      transition: transform 0.3s ease;
    }

    .profile-img:hover {
      transform: scale(1.05);
    }

    .btn-outline-custom {
      border: 1px solid #f57224;
      color: #f57224;
      transition: 0.3s;
    }

    .btn-outline-custom:hover {
      background-color: #f57224;
      color: white;
    }

    .card-header-custom {
      background: linear-gradient(45deg, #f57224, #f89f1e);
      height: 120px;
      border-top-left-radius: .5rem;
      border-top-right-radius: .5rem;
    }

    @media (max-width: 576px) {
      .profile-img {
        width: 110px;
        height: 110px;
      }
    }
  </style>
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="container py-5">
  <div class="card profile-card shadow" data-aos="zoom-in">
    <div class="card-header-custom position-relative">
      <div class="position-absolute top-100 start-50 translate-middle">
        <img src="<?= $final_foto ?>" alt="Foto Profil" class="profile-img">
      </div>
    </div>
    <div class="card-body text-center mt-5">
      <h4 class="fw-bold"><?= htmlspecialchars($user['nama_lengkap']) ?></h4>
      <p class="text-muted mb-3"><?= htmlspecialchars($user['email']) ?></p>

      <div class="d-grid gap-2" data-aos="fade-up" data-aos-delay="100">
        <a href="edit_profil.php" class="btn btn-outline-custom">
          <i class="bi bi-person-circle me-2"></i> Edit Profil
        </a>
        <a href="alamat.php" class="btn btn-outline-custom">
          <i class="bi bi-geo-alt me-2"></i> Alamat
        </a>
        <a href="wishlist.php" class="btn btn-outline-custom">
          <i class="bi bi-heart me-2"></i> Wishlist
        </a>
        <a href="invoice_list.php" class="btn btn-outline-custom">
          <i class="bi bi-receipt me-2"></i> Invoice
        </a>
        <a href="produk_yang_dibeli.php" class="btn btn-outline-custom">
          <i class="bi bi-star me-2"></i> Rating Produk
        </a>
        <a href="logout.php" class="btn btn-outline-custom">
          <i class="bi bi-box-arrow-right me-2"></i> Logout
        </a>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
  AOS.init({
    duration: 800,
    once: true,
  });
</script>
<?php include 'footer.php'; ?>
</body>
</html>
