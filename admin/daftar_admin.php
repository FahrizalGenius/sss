<?php
require "../koneksi.php";

// Proses penyimpanan user (admin/customer)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $nama = $_POST['nama'];
  $email = $_POST['email'];
  $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
  $no_telp = $_POST['telp'];
  $alamat = $_POST['alamat'];
  $gender = $_POST['gender'] == 'Laki-laki' ? 'L' : 'P';
  $role = $_POST['role'];
  $tgl_lahir = isset($_POST['tanggal_lahir']) ? $_POST['tanggal_lahir'] : date('2000-01-01');

  if (!in_array($role, ['admin', 'customer'])) {
    die('Role tidak valid.');
  }

  $stmt = $conn->prepare("INSERT INTO User (nama_lengkap, email, password, no_telepon, alamat, jenis_kelamin, role, tanggal_lahir)
                          VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
  $stmt->bind_param("ssssssss", $nama, $email, $password, $no_telp, $alamat, $gender, $role, $tgl_lahir);
  $stmt->execute();
  $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kelola Pengguna</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
  <style>
    body { background-color: #fff; font-family: 'Segoe UI', sans-serif; }
    .form-container {
      background-color: #e9e9e9;
      padding: 30px;
      border-radius: 10px;
      max-width: 900px;
      margin: 0 auto 40px;
    }
    .btn-purple { background-color: #3F48CC; color: white; }
    .btn-purple:hover { background-color: #2d36a3; }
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

<!-- Judul -->
<div class="container mt-5 mb-3 animate__animated animate__fadeInDown">
  <div class="row justify-content-center">
    <div class="col-lg-9">
      <h5 class="fw-bold">TAMBAH PENGGUNA (ADMIN / CUSTOMER)</h5>
    </div>
  </div>
</div>

<!-- Form Tambah -->
<div class="form-container shadow-sm animate__animated animate__fadeInUp">
  <form method="post">
    <div class="mb-3">
      <label class="form-label">NAMA</label>
      <input type="text" class="form-control" name="nama" required>
    </div>
    <div class="mb-3">
      <label class="form-label">PASSWORD</label>
      <input type="password" class="form-control" name="password" required>
    </div>
    <div class="mb-3">
      <label class="form-label">No Telp</label>
      <input type="text" class="form-control" name="telp" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Email</label>
      <input type="email" class="form-control" name="email" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Alamat</label>
      <input type="text" class="form-control" name="alamat" required>
    </div>
    <div class="mb-3">
      <label class="form-label me-3">Jenis Kelamin</label><br>
      <div class="form-check form-check-inline">
        <input class="form-check-input" type="radio" name="gender" value="Laki-laki" required>
        <label class="form-check-label">Laki-laki</label>
      </div>
      <div class="form-check form-check-inline">
        <input class="form-check-input" type="radio" name="gender" value="Perempuan" required>
        <label class="form-check-label">Perempuan</label>
      </div>
    </div>
    <div class="mb-3">
      <label class="form-label">Role</label>
      <select class="form-select" name="role" required>
        <option value="admin">ADMIN</option>
        <option value="customer">CUSTOMER</option>
      </select>
    </div>
    <button type="submit" class="btn btn-purple px-4">SIMPAN</button>
  </form>
</div>

<!-- Tabel Pengguna -->
<div class="container mt-4 animate__animated animate__fadeInUp">
  <h6 class="fw-bold">List Pengguna</h6>
  <table class="table table-bordered table-hover align-middle">
    <thead class="table-light">
      <tr>
        <th>#</th>
        <th>Nama</th>
        <th>No Telp</th>
        <th>Email</th>
        <th>Alamat</th>
        <th>Gender</th>
        <th>Role</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $no = 1;
      $result = $conn->query("SELECT * FROM User ORDER BY id_user DESC");
      while ($row = $result->fetch_assoc()) {
        $gender = $row['jenis_kelamin'] === 'L' ? 'Laki-laki' : 'Perempuan';
        echo "<tr>
          <td>{$no}</td>
          <td>{$row['nama_lengkap']}</td>
          <td>{$row['no_telepon']}</td>
          <td><a href='mailto:{$row['email']}'>{$row['email']}</a></td>
          <td>{$row['alamat']}</td>
          <td>{$gender}</td>
          <td class='text-uppercase'>{$row['role']}</td>
          <td>
            <a href='edit_admin.php?id={$row['id_user']}' class='btn btn-sm btn-warning' title='Edit'><i class='bi bi-pencil-square'></i></a>
            <a href='hapus_admin.php?id={$row['id_user']}' class='btn btn-sm btn-danger' title='Hapus' onclick='return confirm(\"Yakin ingin menghapus pengguna ini?\")'><i class='bi bi-trash'></i></a>
          </td>
        </tr>";
        $no++;
      }
      ?>
    </tbody>
  </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
