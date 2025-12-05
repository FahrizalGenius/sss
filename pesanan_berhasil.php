<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Order Success</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap CSS & Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      background-color: #f8f9fa;
      min-height: 100vh;
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      display: flex;
      flex-direction: column;
    }

    main {
      flex: 1;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 4rem 1rem;
    }

    .success-card {
      background: #fff;
      padding: 2.5rem;
      border-radius: 1.2rem;
      box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
      max-width: 500px;
      width: 100%;
      text-align: center;
      animation: fadeIn 0.5s ease-in-out;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .check-circle {
      width: 100px;
      height: 100px;
      margin: 0 auto 1.5rem;
      border-radius: 50%;
      background: #d4edda;
      display: flex;
      align-items: center;
      justify-content: center;
      animation: popIn 0.4s ease;
    }

    .check-circle i {
      font-size: 2.5rem;
      color: #28a745;
    }

    @keyframes popIn {
      from { transform: scale(0.8); opacity: 0; }
      to { transform: scale(1); opacity: 1; }
    }

    .success-title {
      font-size: 1.5rem;
      font-weight: 700;
      color: #212529;
      margin-bottom: 0.5rem;
    }

    .success-text {
      font-size: 1rem;
      color: #6c757d;
      margin-bottom: 2rem;
    }

    .btn-orange {
      background-color: #fd7e14;
      color: white;
      font-weight: 600;
      border-radius: 8px;
      padding: 0.6rem 1.2rem;
      transition: background-color 0.3s;
    }

    .btn-orange:hover {
      background-color: #e76f07;
    }

    .btn-outline-orange {
      border: 2px solid #fd7e14;
      color: #fd7e14;
      font-weight: 600;
      border-radius: 8px;
      padding: 0.6rem 1.2rem;
      transition: all 0.3s;
    }

    .btn-outline-orange:hover {
      background-color: #fff3e4;
      color: #e76f07;
      border-color: #e76f07;
    }

    .btn-group-custom {
      display: flex;
      flex-wrap: wrap;
      gap: 1rem;
      justify-content: center;
    }

    @media (max-width: 576px) {
      .btn-group-custom {
        flex-direction: column;
      }

      .btn-group-custom a {
        width: 100%;
      }
    }
  </style>
</head>

<body>
  <!-- Navbar -->
  <header>
    <?php include 'navbar.php'; ?>
  </header>

  <!-- Main Content -->
  <main class="d-flex align-items-center justify-content-center min-vh-100">
  <div class="card shadow-lg p-4 border-0 rounded-4 text-center" style="max-width: 500px; width: 100%;">
    <div class="mb-4">
      <div class="bg-success-subtle rounded-circle d-flex align-items-center justify-content-center mx-auto" style="width: 100px; height: 100px;">
        <i class="bi bi-check-circle-fill text-success fs-1"></i>
      </div>
    </div>
    <h4 class="fw-bold text-dark mb-2">Your order is successfully placed</h4>
    <p class="text-muted mb-4">Your order has arrived at the destination address.</p>
    <div class="d-grid gap-3 d-sm-flex justify-content-sm-center">
      <a href="dashboard.php" class="btn btn-outline-warning fw-semibold">
        <i class="bi bi-grid-fill me-2"></i> GO TO DASHBOARD
      </a>
      <a href="rating.php" class="btn btn-warning fw-semibold text-white">
        RATING DAN ULASAN <i class="bi bi-arrow-right ms-2"></i>
      </a>
    </div>
  </div>
</main>


  <!-- Footer -->
  <footer>
    <?php include 'footer.php'; ?>
  </footer>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
