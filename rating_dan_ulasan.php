<?php
session_start();
require 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Silakan login terlebih dahulu.'); window.location.href='login.php';</script>";
    exit;
}

$id_user = $_SESSION['user_id'];
$id_td = isset($_GET['id_td']) ? (int)$_GET['id_td'] : 0;

// Ambil data produk dari transaksi_detail
$produk_stmt = $conn->prepare("
    SELECT td.id_produk, p.nama_produk 
    FROM transaksi_detail td
    JOIN produk p ON td.id_produk = p.id_produk
    WHERE td.id_transaksi_detail = ?
");
$produk_stmt->bind_param("i", $id_td);
$produk_stmt->execute();
$produk_result = $produk_stmt->get_result();

if ($produk_result->num_rows === 0) {
    echo "<script>alert('Produk tidak ditemukan.'); window.location.href='beranda.php';</script>";
    exit;
}

$data_produk = $produk_result->fetch_assoc();
$id_produk = $data_produk['id_produk'];

// Tangani submit form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_td = isset($_POST['id_td']) ? (int)$_POST['id_td'] : 0;
    $id_produk = isset($_POST['id_produk']) ? (int)$_POST['id_produk'] : 0;
    $rating = isset($_POST['rating']) ? (int)$_POST['rating'] : 0;
    $komentar = trim($_POST['komentar']);
    $foto_ulasan = null;

    // Upload foto jika ada
    if (!empty($_FILES['foto']['name'])) {
        $target_dir = "img/review/";
        $filename = uniqid() . "_" . basename($_FILES["foto"]["name"]);
        $target_file = $target_dir . $filename;

        if (move_uploaded_file($_FILES["foto"]["tmp_name"], $target_file)) {
            $foto_ulasan = $filename;
        }
    }

    // Simpan ulasan
    $stmt = $conn->prepare("INSERT INTO rating_ulasan 
        (id_user, id_produk, id_transaksi_detail, rating, komentar, foto_ulasan, status_ulasan, tanggal_ulasan) 
        VALUES (?, ?, ?, ?, ?, ?, 'Pending', NOW())");
    $stmt->bind_param("iiiiss", $id_user, $id_produk, $id_td, $rating, $komentar, $foto_ulasan);

    if ($stmt->execute()) {
        echo "<script>alert('Ulasan Anda telah dikirim dan menunggu persetujuan.'); window.location.href='detail_produk.php?id=$id_produk';</script>";
        exit;
    } else {
        echo "<script>alert('Gagal menyimpan ulasan: {$stmt->error}');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <title>Beri Rating & Ulasan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body { background-color: #f8f9fa; font-family: 'Segoe UI', sans-serif; }
    .review-box {
      background-color: #fff;
      max-width: 600px;
      margin: 50px auto;
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
    }
    .star-rating i { font-size: 1.8rem; color: #ccc; cursor: pointer; transition: color 0.2s; }
    .star-rating i.active { color: #ffc107; }
    .btn-post { background-color: #fd7e14; color: white; font-weight: 500; border-radius: 6px; }
    .btn-post:hover { background-color: #e86e05; }
  </style>
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="review-box">
  <form method="post" enctype="multipart/form-data">
    <input type="hidden" name="id_td" value="<?= htmlspecialchars($id_td) ?>">
    <input type="hidden" name="id_produk" value="<?= htmlspecialchars($id_produk) ?>">

    <div class="mb-3">
      <label class="form-label">Score</label>
      <div class="star-rating" id="ratingStars">
        <?php for ($i = 1; $i <= 5; $i++): ?>
          <i class="bi bi-star-fill" data-value="<?= $i ?>"></i>
        <?php endfor; ?>
      </div>
      <input type="hidden" name="rating" id="ratingInput" value="0" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Foto Produk</label><br>
      <input type="file" name="foto" class="form-control" accept="image/*">
    </div>

    <div class="mb-3">
      <label class="form-label">Ulasan</label>
      <textarea name="komentar" class="form-control" placeholder="Tulis ulasan anda di sini..." required></textarea>
    </div>

    <div class="d-flex justify-content-between">
      <a href="detail_produk.php?id=<?= $id_produk ?>" class="btn btn-secondary">Batal</a>
      <button type="submit" class="btn btn-post">Kirim Ulasan</button>
    </div>
  </form>
</div>

<script>
  const stars = document.querySelectorAll('#ratingStars i');
  const ratingInput = document.getElementById('ratingInput');

  stars.forEach(star => {
    star.addEventListener('click', () => {
      const rating = parseInt(star.dataset.value);
      ratingInput.value = rating;
      updateStars(rating);
    });
  });

  function updateStars(rating) {
    stars.forEach(star => {
      star.classList.toggle('active', parseInt(star.dataset.value) <= rating);
    });
  }
</script>

<?php include 'footer.php'; ?>
</body>
</html>
