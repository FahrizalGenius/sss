<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Profil Pengguna</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    body {
      background: linear-gradient(to right, #f9f9f9, #f1f1f1);
      font-family: 'Segoe UI', sans-serif;
    }

    .card-profile {
      max-width: 600px;
      margin: 50px auto;
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
      background-color: #ffffff;
    }

    .profile-img {
      width: 150px;
      height: 150px;
      object-fit: cover;
      border-radius: 50%;
      margin: 0 auto 20px auto;
      display: block;
      border: 4px solid #f7a600;
    }

    .form-control {
      border: 1px solid #f7a600;
      border-radius: 8px;
      background-color: #fffdf6;
    }

    .form-label {
      font-weight: 500;
      margin-bottom: 4px;
    }

    .btn-custom {
      font-weight: 600;
      border-radius: 10px;
      transition: 0.3s;
    }

    .btn-logout {
      background-color: #dc3545;
      color: white;
    }

    .btn-logout:hover {
      background-color: #bb2d3b;
    }

    .btn-kembali {
      background-color: #fd7e14;
      color: white;
    }

    .btn-kembali:hover {
      background-color: #e76e06;
    }

    .btn-edit {
      background-color: #ffc107;
      color: white;
    }

    .btn-edit:hover {
      background-color: #e0a800;
    }

    .btn-group-custom {
      gap: 10px;
      justify-content: center;
      margin-top: 20px;
    }
  </style>
</head>
<body>
    <?php include 'navbar.php' ?>
  <div class="card-profile">
    <img src="img/foto/fahri.jpg" alt="Foto Profil" class="profile-img" />

    <!-- Form Info -->
    <form class="text-start">
      <div class="mb-3">
        <label class="form-label">Nama</label>
        <input type="text" class="form-control" value="Kevin Gilbert" readonly />
      </div>
      <div class="mb-3">
        <label class="form-label">Jenis Kelamin</label>
        <input type="text" class="form-control" value="Laki-Laki" readonly />
      </div>
      <div class="mb-3">
        <label class="form-label">Tanggal Lahir</label>
        <input type="text" class="form-control" value="04/05/2003" readonly />
      </div>
      <div class="mb-3">
        <label class="form-label">No. Handphone</label>
        <input type="text" class="form-control" value="085667345211" readonly />
      </div>
      <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="text" class="form-control" value="kevingil@gmail.com" readonly />
      </div>
      <div class="mb-3">
        <label class="form-label">Alamat</label>
        <input type="text" class="form-control" value="Kamal, Bangkalan" readonly />
      </div>

      <!-- Tombol Aksi -->
      <div class="d-flex btn-group-custom">
        <button type="button" class="btn btn-custom btn-logout">LOG OUT ⎋</button>
        <button type="button" class="btn btn-custom btn-kembali">KEMBALI</button>
        <button type="button" class="btn btn-custom btn-edit">EDIT ✎</button>
      </div>
    </form>
  </div>
  <?php include 'footer.php' ?>
</body>
</html>
