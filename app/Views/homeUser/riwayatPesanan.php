<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Riwayat Pesanan</title>
    <link rel="stylesheet" href="<?= base_url('RM-Bersama/public/style/scss/index.css') ?>">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f6f7fb;
            margin: 0;
            padding: 0;
        }

        .riwayat-container {
            max-width: 950px;
            margin: 50px auto;
            background-color: #fff;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            position: relative;
        }

        /* Tombol back */
        .btn-back {
            position: absolute;
            top: 20px;
            left: 20px;
            background-color: white;
            border: none;
            padding: 15px;
            cursor: pointer;
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            font-size: 18px;
            color: #007bff;
        }

        .btn-back:hover {
            background-color: #007bff;
            color: white;
            transform: scale(1.1);
        }

        .riwayat-title {
            font-size: 26px;
            font-weight: bold;
            margin-bottom: 20px;
            color: #2c3e50;
            text-align: center;
        }

        /* Filter Button */
        .filter-bar {
            display: flex;
            justify-content: center;
            gap: 12px;
            margin-bottom: 25px;
            flex-wrap: wrap;
        }

        .filter-btn {
            padding: 10px 18px;
            border: 2px solid transparent;
            background-color: #f0f0f0;
            border-radius: 25px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            outline: none;
        }

        .filter-btn:hover {
            background-color: #e2e2e2;
            transform: scale(1.05);
        }

        .filter-btn.active {
            background-color: #007bff;
            color: white;
            border-color: #007bff;
            box-shadow: 0 4px 15px rgba(0, 123, 255, 0.3);
            transform: translateY(-2px) scale(1.05);
        }

        /* Animasi muncul */
        @keyframes fadeSlideUp {
            0% {
                opacity: 0;
                transform: translateY(10px);
            }

            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Animasi hilang */
        @keyframes fadeSlideDown {
            0% {
                opacity: 1;
                transform: translateY(0);
            }

            100% {
                opacity: 0;
                transform: translateY(10px);
            }
        }

        /* Card Transaksi */
        .transaksi-box {
            margin-bottom: 30px;
            border: 1px solid #eee;
            border-radius: 12px;
            padding: 20px;
            background-color: #fff;
            transition: 0.3s;
            animation: fadeSlideUp 0.4s ease forwards;
        }

        .transaksi-box:hover {
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.06);
            transform: translateY(-3px);
        }

        .transaksi-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 15px;
        }

        .transaksi-header h3 {
            margin: 0;
            font-size: 18px;
            color: #34495e;
        }

        .status {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
            text-transform: capitalize;
        }

        .status.pending {
            background-color: #ffecb3;
            color: #f39c12;
        }

        .status.sukses {
            background-color: #d4edda;
            color: #28a745;
        }

        .status.gagal {
            background-color: #f8d7da;
            color: #c0392b;
        }

        .produk-list {
            margin-top: 15px;
        }

        .produk-item {
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            border-bottom: 1px dashed #eee;
            padding-bottom: 10px;
        }

        .produk-item img {
            width: 70px;
            height: 70px;
            object-fit: cover;
            margin-right: 15px;
            border-radius: 8px;
            border: 1px solid #ddd;
        }

        .produk-item p {
            margin: 0;
            font-size: 15px;
            color: #555;
        }

        .total {
            text-align: right;
            font-weight: bold;
            margin-top: 10px;
            font-size: 16px;
            color: #2c3e50;
        }

        .info-user {
            font-size: 14px;
            color: #666;
            margin-top: 5px;
        }

        .btn-invoice {
            display: inline-block;
            margin-top: 12px;
            padding: 8px 14px;
            background-color: #007bff;
            color: white;
            font-size: 13px;
            border-radius: 6px;
            text-decoration: none;
            transition: 0.3s;
        }

        .btn-invoice:hover {
            background-color: #0056b3;
        }

        .btn-reupload {
            background-color: orange !important;
        }

        @media (max-width: 600px) {
            .transaksi-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .total {
                text-align: left;
            }
        }
    </style>

    <script>
        function filterStatus(status, event) {
            const boxes = document.querySelectorAll('.transaksi-box');
            const buttons = document.querySelectorAll('.filter-btn');

            buttons.forEach(btn => btn.classList.remove('active'));
            event.target.classList.add('active');

            boxes.forEach((box, index) => {
                const boxStatus = box.getAttribute('data-status');
                if (status === 'all' || status === boxStatus) {
                    box.style.display = '';
                    box.style.animation = 'none';
                    setTimeout(() => {
                        box.style.animation = `fadeSlideUp 0.4s ease ${index * 0.05}s forwards`;
                    }, 10);
                } else {
                    // Animasi keluar
                    box.style.animation = 'fadeSlideDown 0.3s ease forwards';
                    setTimeout(() => {
                        box.style.display = 'none';
                    }, 300);
                }
            });
        }
    </script>
</head>

<body>
    <button class="btn-back" onclick="window.location.href='<?= base_url('/') ?>'">← Home</button>
    <div class="riwayat-container">
        <div class="riwayat-title">📦 Riwayat Pesanan</div>

        <div class="filter-bar">
            <button class="filter-btn active" onclick="filterStatus('all', event)">Semua</button>
            <button class="filter-btn" onclick="filterStatus('pending', event)">Pending</button>
            <button class="filter-btn" onclick="filterStatus('sukses', event)">Sukses</button>
            <button class="filter-btn" onclick="filterStatus('gagal', event)">Gagal</button>
        </div>

        <?php if (empty($listTransaksi)): ?>
            <p style="text-align:center; color:#777;">Belum ada riwayat pesanan.</p>
        <?php else: ?>
            <?php foreach ($listTransaksi as $trx): ?>
                <div class="transaksi-box" data-status="<?= esc($trx['status']) ?>">
                    <div class="transaksi-header">
                        <h3>#<?= esc($trx['id']) ?> | <?= date('d M Y H:i', strtotime($trx['tgl_pembayaran'])) ?></h3>
                        <span class="status <?= esc($trx['status']) ?>"><?= ucfirst($trx['status']) ?></span>
                    </div>

                    <div class="info-user">
                        📞 <?= esc($trx['no_hp']) ?> <br> 📍 <?= esc($trx['alamat']) ?>
                    </div>

                    <div class="produk-list">
                        <?php foreach ($trx['produk'] as $item): ?>
                            <div class="produk-item">
                                <img src="<?= base_url('uploads/' . (!empty($item->foto) ? $item->foto : 'produk/default.png')) ?>"
                                    alt="Produk">
                                <p>
                                    <?= esc($item->nama_produk) ?> - <?= $item->jumlah ?> x
                                    Rp<?= number_format($item->harga, 0, ',', '.') ?>
                                    = <strong>Rp<?= number_format($item->subtotal, 0, ',', '.') ?></strong>
                                </p>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <?php if ($trx['status'] == 'gagal' && !empty($trx['catatan_admin'])): ?>
                        <div style="color: red; margin-top: 10px;">
                            <strong>Alasan Gagal:</strong> <?= esc($trx['catatan_admin']) ?>
                        </div>
                        <a href="<?= base_url('/konfirmasi/ulang/' . $trx['id']) ?>" class="btn-invoice btn-reupload">
                            🔄 Upload Ulang Bukti
                        </a>
                    <?php endif; ?>

                    <div class="total">
                        Total Pembayaran: Rp<?= number_format($trx['total_harga'], 0, ',', '.') ?>
                    </div>
                    <a href="<?= base_url('/riwayat/cetak/' . $trx['id']) ?>" class="btn-invoice" target="_blank">🖨 Cetak
                        Nota</a>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
    <div id='cursor'></div>
    <div id='pointer'></div>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Swiper/3.4.1/js/swiper.min.js"></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="<?= base_url('RM-Bersama/public/style/js/script.js') ?>"></script>
</body>

</html>