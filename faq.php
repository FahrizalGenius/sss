<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Silakan login terlebih dahulu.'); window.location.href='login.php';</script>";
    exit;
}

$id_user = (int) $_SESSION['user_id'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>FAQ Section</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(to right, #f8f9fa, #eef2f7);
      font-family: 'Segoe UI', sans-serif;
    }

    .accordion-button {
      border-radius: 16px !important;
      background-color: #ffffff;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.06);
      font-weight: 600;
      font-size: 1rem;
      padding: 1.2rem;
      transition: all 0.3s ease;
    }

    .accordion-button:not(.collapsed) {
      color: #0d6efd;
      background-color: #e9f3ff;
      box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
      border: 1px solid #0d6efd;
    }

    .accordion-button::after {
      content: "\f282";
      font-family: "Bootstrap-icons";
      font-size: 1.2rem;
      transition: transform 0.3s ease;
    }

    .accordion-button:not(.collapsed)::after {
      transform: rotate(180deg);
    }

    .accordion-item {
      border: none;
      margin-bottom: 1rem;
      border-radius: 16px;
      overflow: hidden;
    }

    .accordion-body {
      font-size: 0.95rem;
      color: #495057;
      background-color: #ffffff;
      padding-top: 0.75rem;
      border-radius: 0 0 16px 16px;
    }

    h2.section-title {
      font-weight: 700;
      font-size: 1.75rem;
      text-align: center;
      margin-bottom: 2rem;
      color: #212529;
    }

    .faq-footer {
      text-align: center;
      font-size: 0.95rem;
      color: #6c757d;
      margin-top: 40px;
    }

    .faq-footer a {
      text-decoration: none;
      font-weight: 500;
      color: #0d6efd;
    }

    .faq-footer a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="container py-5">
  <h2 class="section-title">Frequently Ask Questions</h2>

  <div class="accordion" id="faqAccordion">
    <?php
    $query = "SELECT * FROM faq ORDER BY urutan_tampil ASC";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
      $index = 1;
      while ($row = mysqli_fetch_assoc($result)) {
        $pertanyaan = htmlspecialchars($row['pertanyaan']);
        $jawaban = nl2br(htmlspecialchars($row['jawaban']));
        $collapseId = "faq" . $index;
        $headingId = "heading" . $index;
        $isFirst = ($index === 1) ? 'show' : '';
        $collapsed = ($index === 1) ? '' : 'collapsed';
        $ariaExpanded = ($index === 1) ? 'true' : 'false';
    ?>
        <div class="accordion-item">
          <h2 class="accordion-header" id="<?= $headingId ?>">
            <button class="accordion-button <?= $collapsed ?>" type="button" data-bs-toggle="collapse" data-bs-target="#<?= $collapseId ?>" aria-expanded="<?= $ariaExpanded ?>" aria-controls="<?= $collapseId ?>">
              <?= $pertanyaan ?>
            </button>
          </h2>
          <div id="<?= $collapseId ?>" class="accordion-collapse collapse <?= $isFirst ?>" aria-labelledby="<?= $headingId ?>" data-bs-parent="#faqAccordion">
            <div class="accordion-body">
              <?= $jawaban ?>
            </div>
          </div>
        </div>
    <?php
        $index++;
      }
    } else {
      echo '<p class="text-center text-muted">Belum ada pertanyaan yang tersedia.</p>';
    }
    ?>
  </div>

  <div class="faq-footer mt-5">
    My question is not here? <a href="mailto:Enperor@gmail.com">Enperor@gmail.com <i class="bi bi-envelope-fill ms-1"></i></a>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?php include 'footer.php'; ?>
</body>
</html>
