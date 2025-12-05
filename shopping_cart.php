<?php
session_start();
include 'navbar.php';

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Silakan login terlebih dahulu.'); window.location.href='login.php';</script>";
    exit;
}

include 'koneksi.php';

$user_id = intval($_SESSION['user_id']);
$products_in_cart = [];
$total_price = 0;

$query = "
SELECT p.id_produk, p.nama_produk, p.harga, p.gambar, p.stok, k.jumlah
FROM keranjang k
JOIN produk p ON k.id_produk = p.id_produk
WHERE k.id_user = ?
";
$stmt = $conn->prepare($query);
$stmt->bind_param('i', $user_id);
$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    $row['subtotal'] = $row['harga'] * $row['jumlah'];
    $total_price += $row['subtotal'];
    $products_in_cart[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Shopping Cart</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />
  <style>
    body {
      background: linear-gradient(to right, #f8f9fa, #e9ecef);
      font-family: 'Segoe UI', sans-serif;
    }
    .product-img {
      width: 60px;
      border-radius: 8px;
      transition: transform 0.3s ease;
    }
    .product-img:hover {
      transform: scale(1.1);
    }
    .quantity-input {
      width: 60px;
      text-align: center;
      transition: background-color 0.2s ease;
    }
    .summary-box {
      background: #fff;
      box-shadow: 0 4px 20px rgba(0,0,0,0.1);
      padding: 25px;
      border-radius: 16px;
      transition: all 0.3s ease;
    }
    .btn-orange {
      background-color: #fd7e14;
      color: white;
      border: none;
      transition: background-color 0.3s ease, transform 0.2s ease;
    }
    .btn-orange:hover {
      background-color: #e96c0a;
      transform: translateY(-2px);
    }
    .remove-btn {
      cursor: pointer;
      color: #dc3545;
      font-size: 1.3rem;
      transition: color 0.3s ease;
    }
    .remove-btn:hover {
      color: #a71d2a;
    }
    .card-title {
      font-weight: bold;
      font-size: 1.75rem;
      color: #343a40;
    }
    .table td, .table th {
      vertical-align: middle;
      transition: background-color 0.3s ease;
    }
    .input-group button {
      transition: background-color 0.2s ease;
    }
    .header-row {
      display: none;
    }
    @media (min-width: 768px) {
      .header-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 0;
        font-weight: bold;
        border-bottom: 2px solid #dee2e6;
        margin-bottom: 15px;
      }
      .header-row div {
        flex: 1;
        text-align: center;
      }
      .header-row .product-col {
        text-align: left;
        flex: 2;
      }
    }
  </style>
</head>
<body>

  <div class="container py-5">
    <div class="row">
      <div class="col-md-8">
        <div class="card shadow-sm">
          <div class="card-body">
            <h5 class="card-title mb-4">Shopping Cart</h5>

            <?php if (empty($products_in_cart)): ?>
              <p>Keranjang Anda kosong.</p>
              <a href="beranda.php" class="btn btn-primary">Kembali ke Beranda</a>
            <?php else: ?>
              <div class="header-row">
                <div></div>
                <div class="product-col">PRODUCTS</div>
                <div>PRICE</div>
                <div>QUANTITY</div>
                <div>SUB-TOTAL</div>
              </div>

              <div class="table-responsive">
                <table class="table align-middle" id="cart-table">
                  <tbody id="cart-body">
                    <?php foreach ($products_in_cart as $prod): ?>
                    <tr data-id="<?= $prod['id_produk'] ?>" data-price="<?= $prod['harga'] ?>" data-stok="<?= $prod['stok'] ?>">
                      <td class="remove-cell"><span class="remove-btn"><i class="fas fa-times-circle"></i></span></td>
                      <td>
                        <img src="img/<?= htmlspecialchars($prod['gambar'] ?? '') ?>" alt="<?= htmlspecialchars($prod['nama_produk'] ?? '') ?>" class="product-img me-2">
                        <?= htmlspecialchars($prod['nama_produk'] ?? '') ?>
                      </td>
                      <td>Rp<?= number_format($prod['harga'], 0, ',', '.') ?></td>
                      <td>
                        <div class="input-group">
                          <button class="btn btn-outline-secondary btn-minus">-</button>
                          <input type="text" class="form-control quantity-input" value="<?= $prod['jumlah'] ?>">
                          <button class="btn btn-outline-secondary btn-plus">+</button>
                        </div>
                      </td>
                      <td class="sub-total">Rp<?= number_format($prod['harga'], 0, ',', '.') ?></td>
                    </tr>
                    <?php endforeach; ?>
                  </tbody>
                </table>
              </div>

              <a href="beranda.php" class="btn btn-outline-primary mt-3">Lanjutkan Belanja</a>
            <?php endif; ?>
          </div>
        </div>
      </div>
<div class="col-md-4">
  <div class="summary-box">
    <h5 class="mb-3">Cart Totals</h5>
    <div class="d-flex justify-content-between mb-2">
      <span>Sub-total</span>
      <span id="subtotal-amount">Rp<?= number_format($total_price, 0, ',', '.') ?></span>
    </div>
    <div class="d-flex justify-content-between mb-2">
      <span>Shipping</span>
      <span>Gratis</span>
    </div>
    <div class="d-flex justify-content-between mb-3">
      <span>Tax (15%)</span>
      <span id="tax-amount">Rp<?= number_format($total_price * 0.15, 0, ',', '.') ?></span>
    </div>
    <hr>
    <div class="d-flex justify-content-between fw-bold">
      <span>Total</span>
      <span id="total-amount">Rp<?= number_format($total_price * 1.15, 0, ',', '.') ?></span>
    </div>
    <a href="checkout.php">
      <button class="btn btn-orange w-100 mt-4">Lanjut ke Pembayaran</button>
    </a>
  </div>
</div>

    </div>
  </div>

  <script>
// Ganti fungsi animateTextChange untuk format Rp
function animateTextChange(element, newValue) {
  element.style.transition = "opacity 0.3s";
  element.style.opacity = 0;
  setTimeout(() => {
    element.textContent = newValue;
    element.style.opacity = 1;
  }, 300);
}

// Ganti format tampilan total ke Rp
function updateTotals() {
  let subtotal = 0;
  document.querySelectorAll('#cart-body tr').forEach(row => {
    const price = parseFloat(row.getAttribute('data-price')) || 0;
    const quantityInput = row.querySelector('.quantity-input');
    const quantity = parseInt(quantityInput.value) || 1;
    const subTotal = price * quantity;
    const subTotalElement = row.querySelector('.sub-total');
    animateTextChange(subTotalElement, `Rp${formatRupiah(subTotal)}`);
    subtotal += subTotal;
  });

  const tax = +(subtotal * 0.15).toFixed(0);
  const total = +(subtotal + tax).toFixed(0);

  animateTextChange(document.getElementById('subtotal-amount'), `Rp${formatRupiah(subtotal)}`);
  animateTextChange(document.getElementById('tax-amount'), `Rp${formatRupiah(tax)}`);
  animateTextChange(document.getElementById('total-amount'), `Rp${formatRupiah(total)}`);
}

// Fungsi tambahan untuk format angka ke Rupiah
function formatRupiah(angka) {
  return angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
}


    function updateJumlahKeServer(id_produk, jumlah) {
      fetch('update_jumlah_keranjang.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `id_produk=${encodeURIComponent(id_produk)}&jumlah=${encodeURIComponent(jumlah)}`
      })
      .then(res => res.json())
      .then(data => {
        if (data.status !== 'success') {
          alert(data.message || 'Gagal memperbarui jumlah di server.');
        }
      })
      .catch(err => {
        console.error(err);
        alert('Gagal terhubung ke server.');
      });
    }

    document.querySelectorAll('.btn-plus').forEach(btn => {
      btn.addEventListener('click', () => {
        const input = btn.previousElementSibling;
        const row = btn.closest('tr');
        const stok = parseInt(row.dataset.stok);
        let quantity = parseInt(input.value);

        if (quantity < stok) {
          quantity += 1;
          input.value = quantity;
          updateTotals();
          updateJumlahKeServer(row.dataset.id, quantity);
        } else {
          alert('Jumlah melebihi stok yang tersedia!');
        }
      });
    });

    document.querySelectorAll('.btn-minus').forEach(btn => {
      btn.addEventListener('click', () => {
        const input = btn.nextElementSibling;
        let value = parseInt(input.value);
        if (value > 1) {
          value -= 1;
          input.value = value;
          const row = btn.closest('tr');
          updateTotals();
          updateJumlahKeServer(row.dataset.id, value);
        }
      });
    });

    document.querySelectorAll('.quantity-input').forEach(input => {
      input.addEventListener('change', () => {
        const row = input.closest('tr');
        const stok = parseInt(row.dataset.stok);
        let value = parseInt(input.value);

        if (isNaN(value) || value < 1) value = 1;
        if (value > stok) {
          alert('Jumlah melebihi stok yang tersedia!');
          value = stok;
        }

        input.value = value;
        updateTotals();
        updateJumlahKeServer(row.dataset.id, value);
      });
    });

    document.querySelectorAll('.remove-btn').forEach(btn => {
      btn.addEventListener('click', () => {
        if (confirm('Apakah anda yakin ingin menghapus produk dari keranjang?')) {
          const row = btn.closest('tr');
          const id = row.getAttribute('data-id');

          fetch('hapus_keranjang.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `id_produk=${encodeURIComponent(id)}`
          })
          .then(res => res.json())
          .then(data => {
            if (data.status === 'success') {
              row.remove();
              updateTotals();
            } else {
              alert(data.message || 'Terjadi kesalahan saat menghapus produk.');
            }
          })
          .catch(err => {
            console.error(err);
            alert('Gagal menghubungi server.');
          });
        }
      });
    });

    updateTotals();
  </script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <?php include 'footer.php' ?>
</body>
</html>