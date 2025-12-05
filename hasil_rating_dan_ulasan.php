<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Product Review</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8f9fa;
      font-family: 'Segoe UI', sans-serif;
    }

    .review-card {
      background-color: white;
      border-radius: 15px;
      padding: 25px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    }

    .verified {
      color: #28a745;
      font-size: 0.85rem;
    }

    .rating-stars i {
      color: #ffc107;
      font-size: 1.2rem;
    }

    .review-text {
      font-size: 0.9rem;
      color: #6c757d;
    }

    .review-img {
      width: 70px;
      height: auto;
      margin-top: 10px;
      border: 1px solid #dee2e6;
      border-radius: 8px;
    }

    .review-title {
      font-weight: 600;
      font-size: 1.3rem;
      color: #343a40;
      text-align: center;
      margin-bottom: 25px;
    }
  </style>
</head>
<body>
    <?php include 'navbar.php' ?>
  <div class="container mt-5">
    <div class="review-card">
      
      <!-- Title at the Top -->
      <p class="review-title">Review this product</p>

      <div class="row align-items-center">
        <!-- Reviewer Info -->
        <div class="col-md-3 text-start">
          <p class="mb-0 fw-semibold">Kristin Watson</p>
          <p class="verified">✔ Verified Buyer</p>
          <p class="review-text">Laptop-nya bagus, sesuai dengan spek-nya.</p>
          <img src="img/TOZO T6 True Wireless Earbuds.jpeg" alt="Product Image" class="review-img">
        </div>

        <!-- Spacer Column (optional center content if needed) -->
        <div class="col-md-6"></div>

        <!-- Rating -->
        <div class="col-md-3 text-end rating-stars">
          <i class="bi bi-star-fill"></i>
          <i class="bi bi-star-fill"></i>
          <i class="bi bi-star-fill"></i>
          <i class="bi bi-star-fill"></i>
          <i class="bi bi-star-fill"></i>
        </div>
      </div>
    </div>
  </div>
<?php include 'footer.php' ?>
</body>
</html>
