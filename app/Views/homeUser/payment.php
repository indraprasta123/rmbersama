<?php
// Hitung total produk
$totalProduk = 0;
foreach ($keranjang as $item) {
    $totalProduk += $item['harga'] * $item['jumlah'];
}

// Hitung total akhir (produk + ongkir)
$totalPembayaran = $totalProduk + $ongkir;
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Mencegah cache halaman -->
    <meta http-equiv="Cache-Control" content="no-store, no-cache, must-revalidate, max-age=0">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">

    <link rel="stylesheet" href="<?= base_url('RM-Bersama/public/style/scss/index.css') ?>">
    <title>Payment Page</title>
    <style>
        /* ===== Global Font & Background ===== */
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f0f4f8, #d9e4ec);
            margin: 0;
            padding: 0;
            color: #333;
        }

        /* ===== Header Styling ===== */
        .co-header {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            border-bottom: 1px solid rgba(255, 255, 255, 0.4);
        }

        .co-header__logo img {
            transition: transform 0.3s ease;
        }

        .co-header__logo img:hover {
            transform: scale(1.05);
        }

        /* ===== Payment Card Container ===== */
        .payment {
            padding: 20px;
        }

        .payment__wrapper {
            background: rgba(255, 255, 255, 0.85);
            border-radius: 16px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.05);
            padding: 30px;
            backdrop-filter: blur(8px);
            animation: fadeIn 0.5s ease;
        }

        /* ===== Product Item ===== */
        .payment__product__item {
            background: #fff;
            border-radius: 12px;
            padding: 12px;
            margin-bottom: 10px;
            display: flex;
            justify-content: space-between;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .payment__product__item:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.07);
        }

        /* ===== Payment Method Cards ===== */
        .payment__transaksi__item {
            background: #fff;
            border-radius: 12px;
            padding: 15px;
            cursor: pointer;
            transition: all 0.25s ease;
            border: 2px solid transparent;
        }

        .payment__transaksi__item:hover {
            border: 2px solid #FFC107;
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }

        .payment__product__images img {
            width: 150px;
            height: 120px;
        }

        .payment__transaksi__label {
            padding: 10px
        }

        .payment__transaksi__label h3 {
            margin: 0;
        }

        /* ===== Buttons ===== */
        .payment__btn-next {
            display: inline-block;
            padding: 12px 20px;
            background: #FFC107;
            color: white;
            border: 1px solid #FFC107;
            transition: 0.2s ease-in;
            cursor: pointer;
        }

        .payment__btn-next:hover {
            color: #FFC107;
            border: 1px solid #FFC107;
            background: transparent;
            transition: 0.2s ease-in;
        }

        /* ===== Total Pembayaran ===== */
        .payment__transaksi__all-total {
            background: rgba(255, 255, 255, 0.9);
            border-radius: 12px;
            padding: 15px;
            margin-top: 20px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }

        /* ===== Radio Button Hidden ===== */
        .payment__transaksi__item input[type="radio"] {
            display: none;
        }

        /* ===== Efek saat label dipilih ===== */
        .payment__transaksi__item input[type="radio"]:checked+label {
            border: 2px solid #4CAF50;
            box-shadow: 0 0 10px rgba(76, 175, 80, 0.5);
            animation: pulseGlow 1s ease forwards;
            position: relative;
            overflow: hidden;
        }

        /* ===== Shine Animation ===== */
        .payment__transaksi__item input[type="radio"]:checked+label::after {
            content: "";
            position: absolute;
            top: 0;
            left: -75%;
            width: 50%;
            height: 100%;
            background: linear-gradient(120deg,
                    rgba(255, 255, 255, 0) 0%,
                    rgba(255, 255, 255, 0.4) 50%,
                    rgba(255, 255, 255, 0) 100%);
            animation: shine 0.8s ease forwards;
        }

        /* ===== Pulse Glow Animation ===== */
        @keyframes pulseGlow {
            0% {
                transform: scale(1);
                box-shadow: 0 0 0 rgba(76, 175, 80, 0.5);
            }

            50% {
                transform: scale(1.02);
                box-shadow: 0 0 15px rgba(76, 175, 80, 0.7);
            }

            100% {
                transform: scale(1);
                box-shadow: 0 0 10px rgba(76, 175, 80, 0.5);
            }
        }

        /* ===== Shine Movement ===== */
        @keyframes shine {
            0% {
                left: -75%;
            }

            100% {
                left: 125%;
            }
        }


        /* ===== Simple Fade-in Animation ===== */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Efek getar */
        @keyframes shake {
            0% {
                transform: translateX(0);
            }

            20% {
                transform: translateX(-5px);
            }

            40% {
                transform: translateX(5px);
            }

            60% {
                transform: translateX(-5px);
            }

            80% {
                transform: translateX(5px);
            }

            100% {
                transform: translateX(0);
            }
        }

        .shake {
            animation: shake 0.4s ease;
        }
    </style>
</head>

<body>
    <header class="co-header">
        <!-- Header -->
        <nav class="co-header__nav">
            <div class="co-header__logo">
                <a href="/" class="co-header__logo__link">
                    <img src="<?= base_url('RM-Bersama/public/images/logo/bersama.png') ?>" alt="logo">
                </a>
                <h3>RM. Bersama</h3>
            </div>
            <div class="co-header__menu">
                <div class="co-header__menu__flex">
                    <div class="co-header__menu__item none">
                        <div class="co-header__menu__box">
                            <div class="co-header__menu__circle"></div>
                            <p>Checkout</p>
                        </div>
                        <div class="co-header__menu__row none"></div>
                    </div>
                    <div class="co-header__menu__item none">
                        <div class="co-header__menu__box">
                            <div class="co-header__menu__circle"></div>
                            <p>Pengiriman</p>
                        </div>
                        <div class="co-header__menu__row none"></div>
                    </div>
                    <div class="co-header__menu__item">
                        <div class="co-header__menu__box">
                            <div class="co-header__menu__circle bold"></div>
                            <p>Pembayaran</p>
                        </div>
                        <div class="co-header__menu__row none"></div>
                    </div>
                    <div class="co-header__menu__item none">
                        <div class="co-header__menu__box">
                            <div class="co-header__menu__circle"></div>
                            <p>Konfirmasi</p>
                        </div>
                        <div class="co-header__menu__row none"></div>
                    </div>
                    <div class="co-header__menu__item none">
                        <div class="co-header__menu__box">
                            <div class="co-header__menu__circle"></div>
                            <p>Riwayat</p>
                        </div>
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <main>
        <section>
            <form action="/payment/proses" method="POST">
                <div class="payment">
                    <div class="payment__container">
                        <div class="payment__wrapper">

                            <!-- Informasi User -->
                            <div class="payment__user">
                                <div class="payment__user__customer">
                                    <h3><?= esc($pengiriman['nama'] ?? $user->nama) ?></h3>
                                    <h3><?= esc($pengiriman['no_hp'] ?? $user->no_hp) ?></h3>
                                </div>
                                <div class="payment__user__address">
                                    <p><?= esc($pengiriman['alamat'] ?? $user->alamat) ?></p>
                                    <p><?= esc($desaNama) ?>, <?= esc($kecamatanNama) ?></p>
                                </div>
                                <input type="hidden" name="alamat"
                                    value="<?= esc($pengiriman['alamat'] ?? $user->alamat) ?>">
                                <input type="hidden" name="no_hp"
                                    value="<?= esc($pengiriman['no_hp'] ?? $user->no_hp) ?>">
                            </div>

                            <!-- Daftar Produk -->
                            <div class="payment__product">
                                <div class="payment__product__content">
                                    <div class="payment__product__title">
                                        <h3>Produk Dipesan</h3>
                                        <div class="payment__product__label">
                                            <p>Harga Satuan</p>
                                            <p>Jumlah</p>
                                            <p>Subtotal Produk</p>
                                        </div>
                                    </div>

                                    <?php foreach ($keranjang as $index => $item): ?>
                                        <?php $subtotal = $item['harga'] * $item['jumlah']; ?>
                                        <div class="payment__product__item">
                                            <div class="payment__product__left">
                                                <div class="payment__product__images">
                                                    <img src="<?= base_url('uploads/' . $item['foto']) ?>" width="80">
                                                </div>
                                                <div class="payment__product__desc">
                                                    <h5><?= esc($item['nama_produk']) ?></h5>
                                                    <div class="payment__product__accordion">
                                                        <button onclick="accordion('acc-section<?= $index ?>')"
                                                            class="acc-btn" type="button">
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="payment__product__right">
                                                <div class="payment__product__harga-satuan">
                                                    <p class="mobile">Harga Satuan</p>
                                                    <p>Rp<?= number_format($item['harga'], 0, ',', '.') ?></p>
                                                </div>
                                                <div class="payment__product__jumlah">
                                                    <p class="mobile">Jumlah</p>
                                                    <p><?= $item['jumlah'] ?></p>
                                                </div>
                                                <div class="payment__product__subtotal">
                                                    <p class="mobile">Subtotal Produk</p>
                                                    <b>Rp<?= number_format($subtotal, 0, ',', '.') ?></b>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>

                            <!-- Metode Pembayaran -->
                            <div class="payment__transaksi">
                                <div class="payment__transaksi__title">
                                    <h3>Metode Pembayaran</h3>
                                </div>
                                <div class="payment__transaksi__metode">
                                    <div class="payment__transaksi__item">
                                        <input type="radio" name="metode_pembayaran" id="qris" value="qris" required>
                                        <label class="payment__transaksi__label" for="qris">
                                            <div class="payment__transaksi__qris">
                                                <h3>Scan Qris</h3>
                                                <img src="<?= base_url('RM-Bersama/public/images/pict/qris.png') ?>"
                                                    alt="qris">
                                            </div>
                                        </label>
                                    </div>
                                    <div class="payment__transaksi__item">
                                        <input type="radio" name="metode_pembayaran" id="transfer" value="transfer"
                                            required>
                                        <label class="payment__transaksi__label" for="transfer">
                                            <h3>Transfer</h3>
                                            <p>Bank BRI:</p>
                                            <p>6842 0102 1981 532</p>
                                        </label>
                                    </div>
                                    <div class="payment__transaksi__item">
                                        <input type="radio" name="metode_pembayaran" id="cod" value="cod" required>
                                        <label class="payment__transaksi__label" for="cod">
                                            <div class="payment__transaksi__cash">
                                                <h3>Cash/COD</h3>
                                                <img src="<?= base_url('RM-Bersama/public/images/icon/cash-on-delivery.png') ?>"
                                                    alt="cod">
                                            </div>
                                        </label>
                                    </div>
                                </div>

                                <!-- Total Harga -->
                                <div class="payment__transaksi__all-total">
                                    <div class="left">
                                        <p>Subtotal Produk</p>
                                        <p>Ongkir (<?= esc($kecamatanNama) ?>)</p>
                                        <p>Total Pembayaran</p>
                                    </div>
                                    <div class="right">
                                        <p>Rp<?= number_format($totalProduk, 0, ',', '.') ?></p>
                                        <p>Rp<?= number_format($ongkir, 0, ',', '.') ?></p>
                                        <h3>Rp<?= number_format($totalPembayaran, 0, ',', '.') ?></h3>
                                    </div>
                                </div>

                                <input type="hidden" name="total_harga" value="<?= $totalPembayaran ?>">
                            </div>

                            <!-- Tombol -->
                            <div class="payment__next-prev">
                                <a href="/checkout" class="payment__btn-next">Kembali</a>
                                <button type="submit" class="payment__btn-next">Bayar</button>
                            </div>

                        </div>
                    </div>
                </div>
            </form>
        </section>
    </main>
    <div id='cursor'></div>
    <div id='pointer'></div>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Swiper/3.4.1/js/swiper.min.js"></script>
    <script src="<?= base_url('RM-Bersama/public/style/js/script.js') ?>"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const form = document.querySelector('form');
            const metodePembayaran = document.querySelectorAll('input[name="metode_pembayaran"]');
            const metodeContainer = document.querySelector('.payment__transaksi__metode');

            form.addEventListener('submit', function (e) {
                let selected = false;
                metodePembayaran.forEach(radio => {
                    if (radio.checked) {
                        selected = true;
                    }
                });

                if (!selected) {
                    e.preventDefault();
                    metodeContainer.classList.add('shake');
                    setTimeout(() => metodeContainer.classList.remove('shake'), 400);
                }
            });
        });
    </script>

</body>

</html>