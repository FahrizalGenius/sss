<?php
session_start();
include 'koneksi.php';

if (isset($_SESSION['user_id']) && empty($_SESSION['user_nama'])) {
    $id = $_SESSION['user_id'];
    $result = mysqli_query($conn, "SELECT nama_lengkap FROM user WHERE id_user = $id");
    if ($user = mysqli_fetch_assoc($result)) {
        $_SESSION['user_nama'] = $user['nama_lengkap'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>About Us - Emperor Electronics</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css">
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f8f9fa;
    }

    .section-title {
      font-weight: 700;
      font-size: 2rem;
    }

    .lead-text {
      font-size: 1.1rem;
      color: #6c757d;
    }

    .team-img {
      width: 100px;
      height: 100px;
      object-fit: cover;
      border-radius: 50%;
      border: 3px solid rgb(236, 240, 247);
      transition: transform 0.3s ease;
    }

    .team-member-card {
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .team-member-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
    }

    .team-member-card:hover .team-img {
      transform: scale(1.05);
    }

    .badge-custom {
      padding: 0.4rem 0.7rem;
      font-size: 0.75rem;
      border-radius: 0.5rem;
      font-weight: 600;
    }

    @media (max-width: 768px) {
      .section-title {
        font-size: 1.5rem;
      }

      .lead-text {
        font-size: 1rem;
      }
    }
  </style>
</head>
<body>
  <!-- navbar -->
  <?php include 'navbar.php'; ?>

  <!-- About Section -->
  <section class="container py-5">
    <div class="row align-items-center">
      <div class="col-lg-6 mb-4 mb-lg-0" data-aos="fade-right">
        <h1 class="section-title mt-3">Enperor - Essential Needs Provider for Electronics, Reliability, Originality & Reputation</h1>
        <p class="lead-text mt-3">
          Enperor adalah sebuah platform e-commerce yang berfokus pada penyediaan berbagai kebutuhan esensial di bidang elektronik, mulai dari gadget, aksesoris, hingga perangkat rumah tangga pintar. Mengusung nilai utama Reliability (keandalan), Originality (keaslian produk), dan Reputation (reputasi baik), Enperor hadir sebagai solusi belanja online yang aman, terpercaya, dan inovatif.
        </p>
      </div>
      <div class="col-lg-6 text-center" data-aos="zoom-in">
        <img src="img/logo.jpg" class="img-fluid rounded-4 shadow" alt="Team Meeting" width="500" height="500">
      </div>
    </div>
  </section>

  <!-- Team Section -->
  <section class="bg-white py-5">
    <div class="container">
      <div class="text-center mb-5" data-aos="fade-up">
        <h2 class="fw-bold">Meet Our Core Team</h2>
      </div>
      <div class="row g-4 justify-content-center">
        <?php
        $team = [
          ["name" => "Fahrizal Umam", "id" => "230411100056", "img" => "fahri.jpg", "roles" => ["Database","Back End"]],
          ["name" => "Nur Ifatul Izzah", "id" => "230411100007", "img" => "icha.png", "roles" => ["Database"]],
          ["name" => "Amelia Safitri", "id" => "230411100039", "img" => "emi.jpg", "roles" => ["Front End"]],
          ["name" => "Herly Nabila Sahqi", "id" => "230411100022", "img" => "nabila.jpg", "roles" => ["Front End"]]
        ];

        $badge_colors = ["Database" => "primary", "Back End" => "warning", "Front End" => "success"];

        foreach ($team as $index => $member): ?>
          <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="<?= $index * 100 ?>">
            <div class="bg-light text-center p-4 rounded-4 shadow team-member-card h-100">
              <img src="img/foto/<?= $member['img'] ?>" alt="<?= $member['name'] ?>" class="team-img mb-3 shadow">
              <h5 class="fw-bold"><?= $member['name'] ?></h5>
              <p class="text-muted mb-1"><?= $member['id'] ?></p>
              <?php foreach ($member['roles'] as $role): ?>
                <span class="badge bg-<?= $badge_colors[$role] ?> mb-1"><?= $role ?></span>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
  <script>
    AOS.init({
      duration: 1000,
      once: true
    });
  </script>
  <?php include 'footer.php'; ?>
</body>
</html>