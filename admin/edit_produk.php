<?php
include '../koneksi.php';

// Validasi ID produk
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<script>alert('ID produk tidak valid!'); window.location='daftar_produk.php';</script>";
    exit;
}

$id_produk = $_GET['id'];

// Ambil data produk
$query = mysqli_query($conn, "SELECT * FROM Produk 
    LEFT JOIN Spesifikasi_Produk ON Produk.id_produk = Spesifikasi_Produk.id_produk 
    WHERE Produk.id_produk = '$id_produk'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    echo "<script>alert('Produk tidak ditemukan!'); window.location='daftar_produk.php';</script>";
    exit;
}

// Ambil data dropdown
$kategori = mysqli_query($conn, "SELECT * FROM Kategori");
$brand = mysqli_query($conn, "SELECT * FROM Brand");
$pengiriman = mysqli_query($conn, "SELECT * FROM Pengiriman");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id_produk'];
    $nama = $_POST['nama_produk'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $deskripsi = $_POST['deskripsi'];
    $id_kategori = $_POST['id_kategori'];
    $id_brand = $_POST['id_brand'];
    $id_pengiriman = $_POST['id_pengiriman'];
    $size = $_POST['size'];
    $memory = $_POST['memory'];
    $storage = $_POST['storage'];
    $model = $_POST['model'];
    $weight = $_POST['weight'];

    if (!empty($_FILES['gambar']['name'])) {
        $gambar = $_FILES['gambar']['name'];
        $tmp = $_FILES['gambar']['tmp_name'];
        $ext = strtolower(pathinfo($gambar, PATHINFO_EXTENSION));
        $nama_baru = uniqid() . '.' . $ext;
        move_uploaded_file($tmp, "../img/$nama_baru");
        $query_update = "UPDATE Produk SET nama_produk='$nama', harga='$harga', stok='$stok', deskripsi='$deskripsi', id_kategori='$id_kategori', id_brand='$id_brand', id_pengiriman='$id_pengiriman', gambar='$nama_baru' WHERE id_produk='$id'";
    } else {
        $query_update = "UPDATE Produk SET nama_produk='$nama', harga='$harga', stok='$stok', deskripsi='$deskripsi', id_kategori='$id_kategori', id_brand='$id_brand', id_pengiriman='$id_pengiriman' WHERE id_produk='$id'";
    }
    mysqli_query($conn, $query_update);

    $cek = mysqli_query($conn, "SELECT * FROM Spesifikasi_Produk WHERE id_produk='$id'");
    if (mysqli_num_rows($cek) > 0) {
        $query_spesifikasi = "UPDATE Spesifikasi_Produk SET size='$size', memory='$memory', storage='$storage', model='$model', weight='$weight' WHERE id_produk='$id'";
    } else {
        $query_spesifikasi = "INSERT INTO Spesifikasi_Produk (id_produk, size, memory, storage, model, weight)
                              VALUES ('$id', '$size', '$memory', '$storage', '$model', '$weight')";
    }
    mysqli_query($conn, $query_spesifikasi);

    echo "<script>alert('Produk berhasil diperbarui'); window.location='edit_produk.php?id=$id';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
        background: #f5f7fa;
        font-family: 'Segoe UI', sans-serif;
    }

    .card {
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        animation: fadeInUp 0.5s ease;
    }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    h3, h5 {
        font-weight: 600;
    }

    label {
        font-weight: 500;
    }

    img {
        border-radius: 10px;
        border: 1px solid #ddd;
    }

    button.btn-primary {
        font-weight: 500;
    }

    .form-control:focus {
        border-color: #0d6efd;
        box-shadow: 0 0 0 0.2rem rgba(13,110,253,.25);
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

<div class="container">
    <div class="card p-4">
        <h3 class="mb-4">Edit Produk</h3>
        <form action="edit_produk.php?id=<?= $data['id_produk'] ?>" method="post" enctype="multipart/form-data">
            <input type="hidden" name="id_produk" value="<?= $data['id_produk'] ?>">

            <div class="row mb-3">
                <div class="col-md-6">
                    <label>Nama Produk</label>
                    <input type="text" name="nama_produk" value="<?= $data['nama_produk'] ?>" class="form-control" required>
                </div>
                <div class="col-md-3">
                    <label>Harga</label>
                    <input type="number" name="harga" value="<?= $data['harga'] ?>" class="form-control" required>
                </div>
                <div class="col-md-3">
                    <label>Stok</label>
                    <input type="number" name="stok" value="<?= $data['stok'] ?>" class="form-control" required>
                </div>
            </div>

            <div class="mb-3">
                <label>Deskripsi</label>
                <textarea name="deskripsi" class="form-control" rows="4"><?= $data['deskripsi'] ?></textarea>
            </div>

            <div class="row mb-3">
                <div class="col-md-4">
                    <label>Kategori</label>
                    <select name="id_kategori" class="form-control" required>
                        <?php while($k = mysqli_fetch_assoc($kategori)) { ?>
                            <option value="<?= $k['id_kategori'] ?>" <?= $k['id_kategori'] == $data['id_kategori'] ? 'selected' : '' ?>><?= $k['nama_kategori'] ?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label>Brand</label>
                    <select name="id_brand" class="form-control" required>
                        <?php while($b = mysqli_fetch_assoc($brand)) { ?>
                            <option value="<?= $b['id_brand'] ?>" <?= $b['id_brand'] == $data['id_brand'] ? 'selected' : '' ?>><?= $b['nama_brand'] ?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label>Pengiriman</label>
                    <select name="id_pengiriman" class="form-control" required>
                        <?php while($p = mysqli_fetch_assoc($pengiriman)) { ?>
                            <option value="<?= $p['id_pengiriman'] ?>" <?= $p['id_pengiriman'] == $data['id_pengiriman'] ? 'selected' : '' ?>><?= $p['nama_jasa_pengiriman'] ?></option>
                        <?php } ?>
                    </select>
                </div>
            </div>

            <div class="mb-3">
                <label>Gambar Produk (Kosongkan jika tidak diubah)</label>
                <input type="file" name="gambar" class="form-control">
                <img src="../img/<?= $data['gambar'] ?>" class="mt-2" style="max-height: 150px;">
            </div>

            <h5 class="mt-4">Spesifikasi Produk</h5>
            <div class="row mb-3">
                <div class="col-md-4"><input type="text" name="size" value="<?= $data['size'] ?>" class="form-control" placeholder="Size"></div>
                <div class="col-md-4"><input type="text" name="memory" value="<?= $data['memory'] ?>" class="form-control" placeholder="Memory"></div>
                <div class="col-md-4"><input type="text" name="storage" value="<?= $data['storage'] ?>" class="form-control" placeholder="Storage"></div>
            </div>
            <div class="row mb-4">
                <div class="col-md-6"><input type="text" name="model" value="<?= $data['model'] ?>" class="form-control" placeholder="Model"></div>
                <div class="col-md-6"><input type="text" name="weight" value="<?= $data['weight'] ?>" class="form-control" placeholder="Weight"></div>
            </div>

            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
             <a href="daftar_produk.php" class="btn btn-primary">KEMBALI</a>
        </form>
    </div>
</div>

</body>
</html>
