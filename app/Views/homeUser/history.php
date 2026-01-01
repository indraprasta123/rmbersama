<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= base_url('RM-Bersama/public/style/scss/index.css') ?>">
    <title>History Page</title>
</head>

<body>
    <header class="co-header">
        <nav class="co-header__nav">
            <div class="co-header__logo">
                <a href="#p-home" class="co-header__logo__link">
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
                    <div class="co-header__menu__item">
                        <div class="co-header__menu__box">
                            <div class="co-header__menu__circle"></div>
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
                    <div class="co-header__menu__item">
                        <div class="co-header__menu__box">
                            <div class="co-header__menu__circle bold"></div>
                            <p>Riwayat</p>
                        </div>
                    </div>
                </div>
            </div>
        </nav>
    </header>
    <section class="history">
        <div class="history__wrapper">
            <div class="history__title">
                <h2>Pesanan Saya</h2>
                <a href="<?= base_url('index.html') ?>">Beranda</a>
            </div>
            <div class="history__content">
                <div class="history__content__status">
                    <div class="history__content__proses-status">
                        <p>Status Pesanan</p>
                        <h3>Selesai</h3>
                    </div>
                    <div class="history__content__deskripsi">
                        <p>Tanggal Pesanan 04 Maret 2025</p>
                        <p>Indraprasta</p>
                        <p>0857 4052 9930</p>
                        <p>Desa jrakah , Samping mushola rt 1 rw 2 (Rumah cat hijau), KAB. PURWOREJO - BAYAN, JAWA
                            TENGAH</p>
                    </div>
                    <div class="history__content__item">
                        <div class="history__content__left">
                            <p>Nama Produk</p>
                            <p>Jumlah</p>
                            <p>Total Produk</p>
                        </div>
                        <div class="history__content__right">
                            <p>Aqiqah Paket Premium</p>
                            <p>1</p>
                            <p>Rp2.150.000</p>
                        </div>
                    </div>
                    <div class="history__content__item">
                        <div class="history__content__left">
                            <p>Nama Produk</p>
                            <p>Jumlah</p>
                            <p>Total Produk</p>
                        </div>
                        <div class="history__content__right">
                            <p>sate kambing</p>
                            <p>1</p>
                            <p>Rp50.000</p>
                        </div>
                    </div>
                    <div class="history__content__item">
                        <div class="history__content__left">
                            <p>Nama Produk</p>
                            <p>Jumlah</p>
                            <p>Total Produk</p>
                        </div>
                        <div class="history__content__right">
                            <p>Air Mineral</p>
                            <p>4</p>
                            <p>Rp16.000</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</body>

</html>