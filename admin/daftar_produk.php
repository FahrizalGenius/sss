<?php
session_start();
require "../koneksi.php";

// Ambil data dropdown
$kategori = mysqli_query($conn, "SELECT * FROM Kategori");
$brand = mysqli_query($conn, "SELECT * FROM Brand");
$pengiriman = mysqli_query($conn, "SELECT * FROM Pengiriman");

// Proses Simpan Produk + Spesifikasi
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama_produk'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $deskripsi = $_POST['deskripsi'];
    $id_kategori = $_POST['id_kategori'];
    $id_brand = $_POST['id_brand'];
    $id_pengiriman = $_POST['id_pengiriman'];
    $gambar = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];
    $folder = "../img/{$gambar}";

    move_uploaded_file($tmp, $folder);

    // Simpan ke tabel Produk
    $query_produk = "INSERT INTO Produk (nama_produk, harga, stok, gambar, id_kategori, id_brand, id_pengiriman, deskripsi)
                     VALUES ('$nama', '$harga', '$stok', '$gambar', '$id_kategori', '$id_brand', '$id_pengiriman', '$deskripsi')";
    mysqli_query($conn, $query_produk);
    $id_produk_baru = mysqli_insert_id($conn);

    // Simpan ke tabel Spesifikasi_Produk
    $size = $_POST['size'];
    $memory = $_POST['memory'];
    $storage = $_POST['storage'];
    $model = $_POST['model'];
    $weight = $_POST['weight'];

    $query_spesifikasi = "INSERT INTO Spesifikasi_Produk (id_produk, size, memory, storage, model, weight)
                          VALUES ('$id_produk_baru', '$size', '$memory', '$storage', '$model', '$weight')";
    mysqli_query($conn, $query_spesifikasi);

    echo "<script>alert('Produk berhasil ditambahkan!'); window.location='daftar_produk.php';</script>";
}

// Ambil daftar produk + spesifikasi
$produk = mysqli_query($conn, "
    SELECT Produk.*, Kategori.nama_kategori, Brand.nama_brand,
           Spesifikasi_Produk.size, Spesifikasi_Produk.memory, Spesifikasi_Produk.storage,
           Spesifikasi_Produk.model, Spesifikasi_Produk.weight
    FROM Produk
    JOIN Kategori ON Produk.id_kategori = Kategori.id_kategori
    JOIN Brand ON Produk.id_brand = Brand.id_brand
    JOIN Spesifikasi_Produk ON Produk.id_produk = Spesifikasi_Produk.id_produk
");

    function generateRandomString($length = 10) {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charactersLength = strlen($characters);
        $randomString = '';
    
        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[random_int(0, $charactersLength - 1)];
        }
    
        return $randomString;
    }
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Produk</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    .fade-in {
      animation: fadeIn 0.5s ease-in-out both;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(10px); }
      to { opacity: 1; transform: translateY(0); }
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

<div class="container mt-4">
  <h3>Tambah Produk Baru</h3>
  <form action="" method="POST" enctype="multipart/form-data" class="row g-3 bg-light p-4 rounded shadow-sm">
    <div class="col-md-6">
      <label>Nama Produk</label>
      <input type="text" name="nama_produk" class="form-control" required>
    </div>
    <div class="col-md-6">
      <label>Harga</label>
      <input type="number" name="harga" class="form-control" required>
    </div>
    <div class="col-md-6">
      <label>Stok</label>
      <input type="number" name="stok" class="form-control" required>
    </div>
    <div class="col-md-6">
      <label>Gambar</label>
      <input type="file" name="gambar" class="form-control" required>
    </div>
    <div class="col-md-4">
      <label>Kategori</label>
      <select name="id_kategori" class="form-select" required>
        <option value="">Pilih</option>
        <?php while($k = mysqli_fetch_assoc($kategori)) echo "<option value='{$k['id_kategori']}'>{$k['nama_kategori']}</option>"; ?>
      </select>
    </div>
    <div class="col-md-4">
      <label>Brand</label>
      <select name="id_brand" class="form-select" required>
        <option value="">Pilih</option>
        <?php while($b = mysqli_fetch_assoc($brand)) echo "<option value='{$b['id_brand']}'>{$b['nama_brand']}</option>"; ?>
      </select>
    </div>
    <div class="col-md-4">
      <label>Pengiriman</label>
      <select name="id_pengiriman" class="form-select" required>
        <option value="">Pilih</option>
        <?php while($p = mysqli_fetch_assoc($pengiriman)) echo "<option value='{$p['id_pengiriman']}'>{$p['nama_jasa_pengiriman']}</option>"; ?>
      </select>
    </div>
    <div class="col-12">
      <label>Deskripsi</label>
      <textarea name="deskripsi" class="form-control" required></textarea>
    </div>

    <!-- Spesifikasi Produk -->
    <h5 class="mt-3">Spesifikasi</h5>
    <div class="col-md-4">
      <label>Size</label>
      <input type="text" name="size" class="form-control" required>
    </div>
    <div class="col-md-4">
      <label>Memory</label>
      <input type="text" name="memory" class="form-control" required>
    </div>
    <div class="col-md-4">
      <label>Storage</label>
      <input type="text" name="storage" class="form-control" required>
    </div>
    <div class="col-md-6">
      <label>Model</label>
      <input type="text" name="model" class="form-control" required>
    </div>
    <div class="col-md-6">
      <label>Weight</label>
      <input type="text" name="weight" class="form-control" required>
    </div>

    <div class="col-12">
      <button type="submit" class="btn btn-primary w-100">Simpan Produk</button>
    </div>
  </form>

  <!-- Daftar Produk -->
  <div class="mt-5">
    <h4>Daftar Produk</h4>
    <table class="table table-bordered table-striped">
      <thead class="table-dark text-center">
        <tr>
          <th>#</th>
          <th>Nama</th>
          <th>Kategori</th>
          <th>Harga</th>
          <th>Stok</th>
          <th>Size</th>
          <th>Memory</th>
          <th>Storage</th>
          <th>Brand</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody class="text-center">
        <?php $no = 1; while($row = mysqli_fetch_assoc($produk)): ?>
        <tr>
          <td><?= $no++ ?></td>
          <td><?= htmlspecialchars($row['nama_produk']) ?></td>
          <td><?= $row['nama_kategori'] ?></td>
          <td>Rp<?= number_format($row['harga'], 0, ',', '.') ?></td>
          <td><?= $row['stok'] ?></td>
          <td><?= $row['size'] ?></td>
          <td><?= $row['memory'] ?></td>
          <td><?= $row['storage'] ?></td>
          <td><?= $row['nama_brand'] ?></td>
          <td>
            <a href="edit_produk.php?id=<?= $row['id_produk'] ?>" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i></a>
            <a href="hapus_produk.php?id=<?= $row['id_produk'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus?')"><i class="bi bi-trash"></i></a>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>

</body>
</html>
