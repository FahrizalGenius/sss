<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Silakan login terlebih dahulu.'); window.location.href='login.php';</script>";
    exit;
}

$id_user = (int) $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama_lengkap'];
    $email = $_POST['email'];
    $no_telepon = $_POST['no_telepon'];
    $alamat = $_POST['alamat'];
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $jenis_kelamin = $_POST['jenis_kelamin'];

    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['foto']['tmp_name'];
        $fileName = basename($_FILES['foto']['name']);
        $ext = pathinfo($fileName, PATHINFO_EXTENSION);
        $newFileName = 'foto_' . $id_user . '.' . $ext;
        $uploadDir = 'img/';
        $dest_path = $uploadDir . $newFileName;

        $allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];
        if (in_array(strtolower($ext), $allowed_ext)) {
            move_uploaded_file($fileTmpPath, $dest_path);
            $fotoUpdate = ", foto = ?";
        } else {
            $error = "Format gambar tidak diperbolehkan.";
        }
    } else {
        $fotoUpdate = "";
    }

    $sql = "UPDATE user SET nama_lengkap = ?, email = ?, no_telepon = ?, alamat = ?, tanggal_lahir = ?, jenis_kelamin = ?" . $fotoUpdate . " WHERE id_user = ?";
    if ($fotoUpdate) {
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssssi", $nama, $email, $no_telepon, $alamat, $tanggal_lahir, $jenis_kelamin, $newFileName, $id_user);
    } else {
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssssi", $nama, $email, $no_telepon, $alamat, $tanggal_lahir, $jenis_kelamin, $id_user);
    }

    if ($stmt->execute()) {
        header("Location: my_akun.php");
        exit();
    } else {
        $error = "Gagal menyimpan data.";
    }
}

// Fetch data setelah proses form untuk ditampilkan di form
$query = "SELECT * FROM user WHERE id_user = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $id_user);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

include 'navbar.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Profil</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(to right, #fdfcfb, #e2d1c3);
      font-family: 'Segoe UI', sans-serif;
      animation: fadeInBody 0.7s ease-in;
    }

    .edit-card {
      background: #fff;
      padding: 30px;
      border-radius: 18px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.1);
      margin: 50px auto;
      max-width: 650px;
      animation: slideIn 0.6s ease-out;
    }

    .edit-card h3 {
      font-weight: bold;
      margin-bottom: 30px;
      text-align: center;
      color: #343a40;
    }

    label {
      font-weight: 500;
      margin-bottom: 6px;
    }

    .form-control,
    .form-select {
      border-radius: 10px;
      transition: all 0.3s ease-in-out;
    }

    .form-control:focus,
    .form-select:focus {
      border-color: #f57224;
      box-shadow: 0 0 0 0.2rem rgba(245,114,36,0.25);
    }

    .btn-main {
      background: #f57224;
      color: #fff;
      border-radius: 12px;
      padding: 12px 24px;
      font-weight: bold;
      transition: all 0.3s ease;
    }

    .btn-main:hover {
      background: #e55b0d;
      transform: translateY(-2px);
    }

    .btn-cancel {
      background: #6c757d;
      color: #fff;
      border-radius: 12px;
      padding: 12px 24px;
      margin-left: 10px;
    }

    .img-preview {
      max-height: 110px;
      border-radius: 10px;
      margin-bottom: 10px;
      border: 2px solid #ccc;
    }

    @keyframes slideIn {
      from { opacity: 0; transform: translateY(30px); }
      to { opacity: 1; transform: translateY(0); }
    }

    @keyframes fadeInBody {
      from { opacity: 0; }
      to { opacity: 1; }
    }

    @media (max-width: 576px) {
      .edit-card {
        padding: 20px;
      }

      .btn-main,
      .btn-cancel {
        width: 100%;
        margin: 5px 0;
      }
    }
  </style>
</head>
<body>

<div class="container">
  <div class="edit-card">
    <h3>Edit Profil</h3>
    <?php if (isset($error)): ?>
      <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
      <div class="mb-3">
        <label>Nama Lengkap</label>
        <input type="text" name="nama_lengkap" class="form-control" value="<?= htmlspecialchars($user['nama_lengkap']) ?>" required>
      </div>

      <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" required>
      </div>

      <div class="mb-3">
        <label>No Telepon</label>
        <input type="text" name="no_telepon" class="form-control" value="<?= htmlspecialchars($user['no_telepon']) ?>">
      </div>

      <div class="mb-3">
        <label>Alamat</label>
        <textarea name="alamat" class="form-control"><?= htmlspecialchars($user['alamat']) ?></textarea>
      </div>

      <div class="mb-3">
        <label>Tanggal Lahir</label>
        <input type="date" name="tanggal_lahir" class="form-control" value="<?= $user['tanggal_lahir'] ?>">
      </div>

      <div class="mb-3">
        <label>Jenis Kelamin</label>
        <select name="jenis_kelamin" class="form-select">
          <option value="L" <?= ($user['jenis_kelamin'] === 'L') ? 'selected' : '' ?>>Laki-laki</option>
          <option value="P" <?= ($user['jenis_kelamin'] === 'P') ? 'selected' : '' ?>>Perempuan</option>
        </select>
      </div>

      <div class="mb-3">
        <label>Foto Profil</label><br>
        <img src="img/<?= htmlspecialchars($user['foto']) ?>?v=<?= time() ?>" alt="Foto Sekarang" class="img-preview">
        <input type="file" name="foto" class="form-control mt-2">
      </div>

      <div class="d-flex justify-content-center flex-wrap">
        <button type="submit" class="btn btn-main">Simpan</button>
        <a href="my_akun.php" class="btn btn-cancel">Batal</a>
      </div>
    </form>
  </div>
</div>

<?php include 'footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
