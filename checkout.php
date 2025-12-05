<?php
session_start();
include 'navbar.php';

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Silakan login terlebih dahulu.'); window.location.href='login.php';</script>";
    exit;
}

include 'koneksi.php';

$user_id = intval($_SESSION['user_id']);

$alamat_query = $conn->prepare("SELECT * FROM alamat_pengiriman WHERE id_user = ?");
$alamat_query->bind_param('i', $user_id);
$alamat_query->execute();
$alamat_result = $alamat_query->get_result();
$alamat_list = $alamat_result->fetch_all(MYSQLI_ASSOC);

$pengiriman_result = $conn->query("SELECT * FROM pengiriman ORDER BY nama_jasa_pengiriman");
$pengiriman_list = $pengiriman_result->fetch_all(MYSQLI_ASSOC);

$buy_now = isset($_GET['buy_now']) && $_GET['buy_now'] == '1';
$cart_items = [];
$total_price = 0;

if ($buy_now) {
    $id_produk = intval($_GET['id_produk'] ?? 0);
    $jumlah = intval($_GET['jumlah'] ?? 1);

    $produk_stmt = $conn->prepare("SELECT id_produk, nama_produk, harga FROM produk WHERE id_produk = ?");
    $produk_stmt->bind_param('i', $id_produk);
    $produk_stmt->execute();
    $produk_res = $produk_stmt->get_result();

    if ($produk = $produk_res->fetch_assoc()) {
        $subtotal = $produk['harga'] * $jumlah;
        $total_price = $subtotal;
        $produk['jumlah'] = $jumlah;
        $produk['subtotal'] = $subtotal;
        $cart_items[] = $produk;
    } else {
        echo "<script>alert('Produk tidak ditemukan.'); window.location.href='beranda.php';</script>";
        exit;
    }
} else {
    $cart_query = $conn->prepare("
        SELECT p.id_produk, p.nama_produk, p.harga, k.jumlah 
        FROM keranjang k 
        JOIN produk p ON k.id_produk = p.id_produk 
        WHERE k.id_user = ?
    ");
    $cart_query->bind_param('i', $user_id);
    $cart_query->execute();
    $cart_result = $cart_query->get_result();

    while ($row = $cart_result->fetch_assoc()) {
        $subtotal = $row['harga'] * $row['jumlah'];
        $total_price += $subtotal;
        $row['subtotal'] = $subtotal;
        $cart_items[] = $row;
    }
}

$coupon_error = '';
$coupon_data = null;
$discount_percent = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_order'])) {
    $checkout_mode = $_POST['checkout_mode'] ?? 'cart';

    if ($checkout_mode === 'buy_now') {
        $id_produk = intval($_POST['id_produk'] ?? 0);
        $jumlah = intval($_POST['jumlah'] ?? 1);

        $stmt = $conn->prepare("SELECT id_produk, nama_produk, harga FROM produk WHERE id_produk = ?");
        $stmt->bind_param('i', $id_produk);
        $stmt->execute();
        $res = $stmt->get_result();

        if ($produk = $res->fetch_assoc()) {
            $subtotal = $produk['harga'] * $jumlah;
            $total_price = $subtotal;
            $produk['jumlah'] = $jumlah;
            $produk['subtotal'] = $subtotal;
            $cart_items = [$produk];
        } else {
            echo "<script>alert('Produk tidak ditemukan'); window.location.href='beranda.php';</script>";
            exit;
        }
    } else {
        $cart_items = [];
        $total_price = 0;

        $cart_query = $conn->prepare("
            SELECT p.id_produk, p.nama_produk, p.harga, k.jumlah 
            FROM keranjang k 
            JOIN produk p ON k.id_produk = p.id_produk 
            WHERE k.id_user = ?
        ");
        $cart_query->bind_param('i', $user_id);
        $cart_query->execute();
        $cart_result = $cart_query->get_result();

        while ($row = $cart_result->fetch_assoc()) {
            $subtotal = $row['harga'] * $row['jumlah'];
            $total_price += $subtotal;
            $row['subtotal'] = $subtotal;
            $cart_items[] = $row;
        }
    }

    $id_alamat = intval($_POST['alamat']);
    $id_pengiriman = intval($_POST['pengiriman']);
    $metode_pembayaran = $_POST['metode_pembayaran'] ?? 'COD';
    $kode_kupon = trim($_POST['kode_kupon'] ?? '');

    $id_coupon = null;
    $discount_percent = 0;
    if ($kode_kupon !== '') {
        $kupon_stmt = $conn->prepare("SELECT * FROM coupon_code WHERE kode = ? AND tanggal_mulai <= CURDATE() AND tanggal_berakhir >= CURDATE() AND kuota > 0");
        $kupon_stmt->bind_param('s', $kode_kupon);
        $kupon_stmt->execute();
        $kupon_res = $kupon_stmt->get_result();
        if ($kupon_res->num_rows === 1) {
            $coupon_data = $kupon_res->fetch_assoc();
            $id_coupon = $coupon_data['id_coupon'];
            $discount_percent = intval($coupon_data['diskon_persen']);
        } else {
            $coupon_error = "Kode kupon tidak valid atau sudah tidak berlaku.";
        }
    }

    $ewallet_type = null;
    if ($metode_pembayaran === 'E-Wallet') {
    $allowed_ewallets = ['ShopeePay', 'GoPay', 'DANA'];
    $requested_ewallet = $_POST['ewallet_type'] ?? null;

    if (in_array($requested_ewallet, $allowed_ewallets)) {
        $ewallet_type = $requested_ewallet;
    } else {
        $coupon_error = "Jenis E-Wallet tidak valid.";
    }
}
    if (!$coupon_error) {
        $pengiriman_stmt = $conn->prepare("SELECT biaya FROM pengiriman WHERE id_pengiriman = ?");
        $pengiriman_stmt->bind_param('i', $id_pengiriman);
        $pengiriman_stmt->execute();
        $pengiriman_res = $pengiriman_stmt->get_result();
        $shipping_cost = 0;
        if ($row = $pengiriman_res->fetch_assoc()) {
            $shipping_cost = floatval($row['biaya']);
        }

        $subtotal = $total_price;
        $tax = $subtotal * 0.15;
        $discount = ($subtotal * $discount_percent) / 100;
        $total = $subtotal + $tax + $shipping_cost - $discount;

        $no_resi = 'RESI-' . strtoupper(bin2hex(random_bytes(3))) . time();

        // Pastikan tabel transaksi sudah punya kolom ewallet_type VARCHAR NULL
        $insert_transaksi = $conn->prepare("INSERT INTO transaksi (id_user, id_alamat, id_coupon, no_resi, tanggal_transaksi, total_harga, tax, shipping_cost, status_pembayaran, status_pengiriman, metode_pembayaran, ewallet_type) VALUES (?, ?, ?, ?, NOW(), ?, ?, ?, 'pending', 'diproses', ?, ?)");
        $insert_transaksi->bind_param('iiisddsss', $user_id, $id_alamat, $id_coupon, $no_resi, $total, $tax, $shipping_cost, $metode_pembayaran, $ewallet_type);
        if ($insert_transaksi->execute()) {
            $id_transaksi = $conn->insert_id;

            $insert_detail = $conn->prepare("INSERT INTO transaksi_detail (id_transaksi, id_produk, jumlah, harga_satuan, subtotal) VALUES (?, ?, ?, ?, ?)");
            foreach ($cart_items as $item) {
                $insert_detail->bind_param('iiidd', $id_transaksi, $item['id_produk'], $item['jumlah'], $item['harga'], $item['subtotal']);
                $insert_detail->execute();

                $update_stok = $conn->prepare("UPDATE produk SET stok = stok - ? WHERE id_produk = ?");
                $update_stok->bind_param('ii', $item['jumlah'], $item['id_produk']);
                $update_stok->execute();
            }

            if ($checkout_mode === 'cart') {
                $delete_cart = $conn->prepare("DELETE FROM keranjang WHERE id_user = ?");
                $delete_cart->bind_param('i', $user_id);
                $delete_cart->execute();
            }

            if ($id_coupon) {
                $update_kuota = $conn->prepare("UPDATE coupon_code SET kuota = kuota - 1 WHERE id_coupon = ?");
                $update_kuota->bind_param('i', $id_coupon);
                $update_kuota->execute();
            }

            echo "<script>alert('Pesanan berhasil dibuat. Terima kasih!'); window.location.href='treck_order.php';</script>";
            exit;
        } else {
            $coupon_error = "Terjadi kesalahan saat menyimpan transaksi.";
        }
    }
}

$today = date('Y-m-d');

$stmt = $conn->prepare("
    SELECT id_coupon, kode, diskon_persen 
    FROM coupon_code
    WHERE tanggal_mulai <= ?
      AND tanggal_berakhir >= ?
      AND kuota > 0
");
$stmt->bind_param('ss', $today, $today);
$stmt->execute();
$result = $stmt->get_result();
$kupon_list = $result->fetch_all(MYSQLI_ASSOC);

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <title>Checkout</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        body {
            background: linear-gradient(to bottom right, #f8f9fa, #e9ecef);
        }
        h2, h4 {
            font-weight: 700;
        }
        .order-summary {
            border: 1px solid #dee2e6;
            transition: box-shadow 0.3s ease, transform 0.3s ease;
        }
        .order-summary:hover {
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
            transform: scale(1.01);
        }
        .list-group-item.total-cost {
            background-color: #e9f7ef;
            font-size: 1.2rem;
            font-weight: 700;
            border-top: 2px solid #28a745;
        }
        .fade-in {
            animation: fadeIn 0.8s ease-in-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @media (max-width: 991.98px) {
            .d-flex.flex-lg-row {
                flex-direction: column !important;
            }
            .order-summary {
                max-width: 100% !important;
                margin-top: 2rem;
            }
        }
    </style>
</head>
<body>
<div class="container my-4">
    <h2 class="mb-3 text-center text-primary fade-in">Checkout</h2>

    <?php if ($coupon_error): ?>
        <div class="alert alert-danger fade-in"><?= htmlspecialchars($coupon_error) ?></div>
    <?php endif; ?>

    <div class="d-flex flex-column flex-lg-row gap-4">
        <!-- Form kiri -->
        <form method="post" id="checkoutForm" class="flex-grow-1 fade-in">
            <input type="hidden" name="checkout_mode" value="<?= $buy_now ? 'buy_now' : 'cart' ?>">
            <?php if ($buy_now): ?>
                <input type="hidden" name="id_produk" value="<?= $cart_items[0]['id_produk'] ?>">
                <input type="hidden" name="jumlah" value="<?= $cart_items[0]['jumlah'] ?>">
            <?php endif; ?>

            <h4>Alamat Pengiriman</h4>
            <select class="form-select mb-3" name="alamat" required>
                <option value="">-- Pilih alamat pengiriman --</option>
                <?php foreach ($alamat_list as $alamat): ?>
                    <option value="<?= $alamat['id_alamat'] ?>"><?= htmlspecialchars($alamat['alamat_lengkap']) ?></option>
                <?php endforeach; ?>
            </select>

            <h4>Metode Pengiriman</h4>
            <select class="form-select mb-3" name="pengiriman" id="pengiriman" required>
                <option value="">-- Pilih metode pengiriman --</option>
                <?php foreach ($pengiriman_list as $pengiriman): ?>
                    <option value="<?= $pengiriman['id_pengiriman'] ?>" data-biaya="<?= $pengiriman['biaya'] ?>">
                        <?= htmlspecialchars($pengiriman['nama_jasa_pengiriman']) ?> - Rp <?= number_format($pengiriman['biaya'],0,',','.') ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <h4>Metode Pembayaran</h4>
            <select class="form-select mb-3" name="metode_pembayaran" id="metode_pembayaran" required>
                <option value="COD">COD (Bayar di Tempat)</option>
                <option value="E-Wallet">E-Wallet</option>
            </select>

            <div class="mb-3 d-none" id="ewalletOptions">
                <label for="ewallet_type" class="form-label">Pilih E-Wallet</label>
                <select name="ewallet_type" id="ewallet_type" class="form-select">
                    <option value="GoPay">GoPay</option>
                    <option value="ShopeePay">ShopeePay</option>
                    <option value="DANA">DANA</option>
                </select>
            </div>

            <h4>Kode Kupon</h4>
            <select name="kode_kupon" class="form-select mb-3">
                <option value="">-- Pilih kode kupon (jika ada) --</option>
                <?php foreach ($kupon_list as $kupon): ?>
                    <option value="<?= htmlspecialchars($kupon['kode']) ?>" <?= ($kode_kupon ?? '') === $kupon['kode'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($kupon['kode']) ?> (Diskon <?= $kupon['diskon_persen'] ?>%)
                    </option>
                <?php endforeach; ?>
            </select>

            <button type="submit" name="submit_order" class="btn btn-success w-100 mt-3">Bayar Sekarang <i class="bi bi-check-circle ms-1"></i></button>
        </form>

        <!-- Ringkasan kanan -->
        <aside class="order-summary p-4 rounded bg-white shadow fade-in" style="min-width: 320px; max-width: 400px;">
            <h4 class="mb-3">Ringkasan Pesanan</h4>
            <ul class="list-group mb-3" id="orderSummaryList">
                <?php foreach ($cart_items as $item): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <?= htmlspecialchars($item['nama_produk']) ?> (x<?= $item['jumlah'] ?>)
                        <span>Rp <?= number_format($item['subtotal'],0,',','.') ?></span>
                    </li>
                <?php endforeach; ?>
                <li class="list-group-item d-flex justify-content-between">
                    <span>Subtotal</span>
                    <span id="subtotalDisplay">Rp <?= number_format($total_price,0,',','.') ?></span>
                </li>
                <li class="list-group-item d-flex justify-content-between">
                    <span>Pajak (15%)</span>
                    <span id="taxDisplay">Rp <?= number_format($total_price * 0.15,0,',','.') ?></span>
                </li>
                <li class="list-group-item d-flex justify-content-between">
                    <span>Ongkir</span>
                    <span id="shippingCostDisplay">Rp 0</span>
                </li>
                <li class="list-group-item d-flex justify-content-between">
                    <span>Diskon</span>
                    <span id="discountDisplay">Rp 0</span>
                </li>
                <li class="list-group-item d-flex justify-content-between total-cost">
                    <strong>Total</strong>
                    <strong id="totalCost">Rp <?= number_format($total_price * 1.15,0,',','.') ?></strong>
                </li>
            </ul>
        </aside>
    </div>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
<script>
    AOS.init();
    const pengirimanSelect = document.getElementById('pengiriman');
    const metodePembayaranSelect = document.getElementById('metode_pembayaran');
    const ewalletOptions = document.getElementById('ewalletOptions');

    const subtotal = <?= json_encode($total_price) ?>;
    const taxRate = 0.15;

    function formatRupiah(number) {
        return 'Rp ' + number.toLocaleString('id-ID', {minimumFractionDigits: 0});
    }

    function updateCosts() {
        const ongkir = parseInt(pengirimanSelect.selectedOptions[0]?.dataset.biaya) || 0;
        const kodeKuponSelect = document.querySelector('select[name="kode_kupon"]');
        let discountPercent = 0;
        if (kodeKuponSelect) {
            const selectedOption = kodeKuponSelect.selectedOptions[0];
            if (selectedOption && selectedOption.value !== '') {
                const txt = selectedOption.text;
                const regex = /Diskon (\d+)%/i;
                const match = txt.match(regex);
                if (match) {
                    discountPercent = parseInt(match[1]);
                }
            }
        }
        const tax = subtotal * taxRate;
        const discount = subtotal * discountPercent / 100;
        const total = subtotal + tax + ongkir - discount;
        document.getElementById('subtotalDisplay').textContent = formatRupiah(subtotal);
        document.getElementById('taxDisplay').textContent = formatRupiah(tax);
        document.getElementById('shippingCostDisplay').textContent = formatRupiah(ongkir);
        document.getElementById('discountDisplay').textContent = formatRupiah(discount);
        document.getElementById('totalCost').textContent = formatRupiah(total);
    }

    pengirimanSelect.addEventListener('change', updateCosts);
    const kodeKuponSelect = document.querySelector('select[name="kode_kupon"]');
    if (kodeKuponSelect) {
        kodeKuponSelect.addEventListener('change', updateCosts);
    }
    metodePembayaranSelect.addEventListener('change', () => {
        if (metodePembayaranSelect.value === 'E-Wallet') {
            ewalletOptions.classList.remove('d-none');
            document.getElementById('ewallet_type').setAttribute('required', 'required');
        } else {
            ewalletOptions.classList.add('d-none');
            document.getElementById('ewallet_type').removeAttribute('required');
        }
    });
    window.onload = () => {
        updateCosts();
        if (metodePembayaranSelect.value === 'E-Wallet') {
            ewalletOptions.classList.remove('d-none');
            document.getElementById('ewallet_type').setAttribute('required', 'required');
        }
    };
</script>
</body>
</html>