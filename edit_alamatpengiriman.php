<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Silakan login terlebih dahulu.'); window.location.href='login.php';</script>";
    exit;
}

$id_user = (int)$_SESSION['user_id'];

if (!isset($_GET['id'])) {
    echo "<script>alert('ID alamat tidak ditemukan.'); window.location.href='alamat.php';</script>";
    exit;
}

$id_alamat = (int)$_GET['id'];

// Ambil data alamat milik user
$stmt = $conn->prepare("SELECT * FROM alamat_pengiriman WHERE id_alamat = ? AND id_user = ?");
$stmt->bind_param("ii", $id_alamat, $id_user);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "<script>alert('Alamat tidak ditemukan atau bukan milik Anda.'); window.location.href='alamat.php';</script>";
    exit;
}

$alamat = $result->fetch_assoc();

// Proses update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_penerima = $_POST['nama_penerima'];
    $no_telepon = $_POST['no_telepon'];
    $alamat_lengkap = $_POST['alamat_lengkap'];
    $kota = $_POST['kota'];
    $kode_pos = $_POST['kode_pos'];
    $provinsi = $_POST['provinsi'];

    $update_stmt = $conn->prepare("UPDATE alamat_pengiriman SET nama_penerima = ?, no_telepon = ?, alamat_lengkap = ?, kota = ?, kode_pos = ?, provinsi = ? WHERE id_alamat = ? AND id_user = ?");
    $update_stmt->bind_param("ssssssii", $nama_penerima, $no_telepon, $alamat_lengkap, $kota, $kode_pos, $provinsi, $id_alamat, $id_user);
    $update_stmt->execute();

    echo "<script>alert('Alamat berhasil diperbarui.'); window.location.href='alamat.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Alamat Pengiriman</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include 'navbar.php'; ?>
<div class="container py-5">
  <h2 class="mb-4 text-center">Edit Alamat Pengiriman</h2>

  <div class="row">
    <div class="col-md-6 mx-auto">
      <div class="card p-4 mb-4">
        <form method="post">
          <div class="mb-2">
            <input type="text" name="nama_penerima" class="form-control" value="<?= htmlspecialchars($alamat['nama_penerima']) ?>" required>
          </div>
          <div class="mb-2">
            <input type="text" name="no_telepon" class="form-control" value="<?= htmlspecialchars($alamat['no_telepon']) ?>" required>
          </div>
          <div class="mb-2">
            <textarea name="alamat_lengkap" class="form-control" required><?= htmlspecialchars($alamat['alamat_lengkap']) ?></textarea>
          </div>
          <div class="mb-2">
            <input type="text" name="kota" class="form-control" value="<?= htmlspecialchars($alamat['kota']) ?>" required>
          </div>
          <div class="mb-2">
            <input type="text" name="kode_pos" class="form-control" value="<?= htmlspecialchars($alamat['kode_pos']) ?>" required>
          </div>
          <div class="mb-3">
            <input type="text" name="provinsi" class="form-control" value="<?= htmlspecialchars($alamat['provinsi']) ?>" required>
          </div>
          <div class="d-flex justify-content-between">
            <a href="alamat.php" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<?php include 'footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
