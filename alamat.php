<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Silakan login terlebih dahulu.'); window.location.href='login.php';</script>";
    exit;
}

$id_user = (int)$_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_penerima = $_POST['nama_penerima'];
    $no_telepon = $_POST['no_telepon'];
    $alamat_lengkap = $_POST['alamat_lengkap'];
    $kota = $_POST['kota'];
    $kode_pos = $_POST['kode_pos'];
    $provinsi = $_POST['provinsi'];

    $stmt = $conn->prepare("INSERT INTO alamat_pengiriman (id_user, nama_penerima, no_telepon, alamat_lengkap, kota, kode_pos, provinsi) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("issssss", $id_user, $nama_penerima, $no_telepon, $alamat_lengkap, $kota, $kode_pos, $provinsi);
    $stmt->execute();

    echo "<script>alert('Alamat berhasil ditambahkan.'); window.location.href='alamat.php';</script>";
    exit;
}

$alamat_result = $conn->prepare("SELECT * FROM alamat_pengiriman WHERE id_user = ? ORDER BY created_at DESC");
$alamat_result->bind_param("i", $id_user);
$alamat_result->execute();
$alamat_data = $alamat_result->get_result();
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Alamat Pengiriman</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f8f9fa;
    }

    .card:hover {
      transform: translateY(-3px);
      box-shadow: 0 6px 16px rgba(0, 0, 0, 0.12);
      transition: all 0.3s ease-in-out;
    }

    .form-control:focus {
      border-color: #0d6efd;
      box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
    }
  </style>
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="container py-5">
  <h2 class="text-center mb-5" data-aos="fade-down">Alamat Pengiriman Saya</h2>

  <div class="row justify-content-center mb-5">
    <div class="col-lg-6">
      <div class="card shadow-sm p-4" data-aos="zoom-in">
        <h5 class="mb-3">Tambah Alamat Baru</h5>
        <form method="post" novalidate>
          <div class="form-floating mb-3">
            <input type="text" name="nama_penerima" class="form-control" placeholder="Nama Penerima" required>
            <label>Nama Penerima</label>
          </div>
          <div class="form-floating mb-3">
            <input type="text" name="no_telepon" class="form-control" placeholder="No Telepon" required>
            <label>No Telepon</label>
          </div>
          <div class="form-floating mb-3">
            <textarea name="alamat_lengkap" class="form-control" placeholder="Alamat Lengkap" required style="height: 100px;"></textarea>
            <label>Alamat Lengkap</label>
          </div>
          <div class="form-floating mb-3">
            <input type="text" name="kota" class="form-control" placeholder="Kota" required>
            <label>Kota</label>
          </div>
          <div class="form-floating mb-3">
            <input type="text" name="kode_pos" class="form-control" placeholder="Kode Pos" required>
            <label>Kode Pos</label>
          </div>
          <div class="form-floating mb-4">
            <input type="text" name="provinsi" class="form-control" placeholder="Provinsi" required>
            <label>Provinsi</label>
          </div>
          <div class="d-grid gap-2">
            <button type="submit" class="btn btn-primary">Simpan Alamat</button>
            <a href="my_akun.php" class="btn btn-outline-secondary">Kembali</a>
          </div>
        </form>
      </div>
    </div>
  </div>

  <h4 class="mb-4" data-aos="fade-right">Daftar Alamat Tersimpan</h4>

  <?php $i = 0; while ($alamat = $alamat_data->fetch_assoc()): ?>
    <div class="card mb-3 p-3 shadow-sm" data-aos="fade-up" data-aos-delay="<?= $i * 100 ?>">
      <h6 class="fw-semibold mb-1"><?= htmlspecialchars($alamat['nama_penerima']) ?> (<?= htmlspecialchars($alamat['no_telepon']) ?>)</h6>
      <p class="mb-1"><?= htmlspecialchars($alamat['alamat_lengkap']) ?>, <?= htmlspecialchars($alamat['kota']) ?>, <?= htmlspecialchars($alamat['provinsi']) ?> - <?= htmlspecialchars($alamat['kode_pos']) ?></p>
      <small class="text-muted">Ditambahkan pada: <?= $alamat['created_at'] ?></small>
      <div class="mt-2">
        <a href="edit_alamatpengiriman.php?id=<?= $alamat['id_alamat'] ?>" class="btn btn-sm btn-outline-primary me-2">
          <i class="bi bi-pencil-square"></i> Edit
        </a>
        <a href="hapus_alamatpengiriman.php?id=<?= $alamat['id_alamat'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin ingin menghapus alamat ini?');">
          <i class="bi bi-trash"></i> Hapus
        </a>
      </div>
    </div>
  <?php $i++; endwhile; ?>
</div>

<?php include 'footer.php'; ?>

<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
  AOS.init({
    duration: 800,
    once: true,
  });
</script>
</body>
</html>
