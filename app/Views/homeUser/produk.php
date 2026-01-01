<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="https://fonts.googleapis.com/css?family=Poppins:100,200,300,400,500,600,700,800,900" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Great+Vibes&amp;display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.5.8/slick.min.css">
    <link rel="stylesheet" type="text/css"
        href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.5.8/slick-theme.min.css" />
    <link rel="stylesheet" href="<?= base_url('RM-Bersama/public/style/scss/index.css') ?>">
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <title>Produk Page</title>
</head>

<body>
    <header class="head">
        <nav class="head__nav">
            <div class="head__logo">
                <a href="#p-home" class="head__logo__link">
                    <img class="head__logo__icon" src="<?= base_url('RM-Bersama/public/images/logo/bersama.png') ?>"
                        alt="logo">
                </a>
            </div>
            <div class="head__menu">
                <ul class="head__menu__list animation">
                    <li class="head__menu__item">
                        <a href="<?= base_url('homeUser/home') ?>" class="head__menu__link hover">Beranda</a>
                    </li>
                    <li class="head__menu__item">
                        <a href="<?= base_url('homeUser/about') ?>" class="head__menu__link hover">Tentang</a>
                    </li>
                    <li class="head__menu__item">
                        <a href="<?= base_url('/homeUser/produk') ?>" class="head__menu__link hover"
                            id="bold">Produk</a>
                    </li>
                    <li class="head__menu__item">
                        <a href="<?= base_url('homeUser/contact') ?>" class="head__menu__link hover">Kontak</a>
                    </li>
                </ul>
            </div>
            <div class="header__right" style="display: flex; align-items: center; gap: 20px;">
                <div class="dropdown">
                    <?php if (session()->get('loginUser')): ?>
                        <div class="header__right dropdown">
                            <a href="#" class="header__profile">
                                <img src="<?= base_url('uploads/' . session()->get('profil')) ?>" alt="Foto Profil">
                            </a>
                            <div class="dropdown-menu">
                                <a href="<?= base_url('/homeUser/profile') ?>"><i class="fa fa-user"></i> Profil Saya</a>
                                <a href="/riwayat">Riwayat Pesanan</a>
                                <a href="#" id="btn-logout" data-logout-url="<?= base_url('logoutUser') ?>"><i
                                        class="fa fa-sign-out"></i> Logout</a>
                            </div>
                        </div>
                    <?php else: ?>
                        <a class="loginUser-btn" href="<?= base_url('/loginUser') ?>" class="header__login">Login</a>
                    <?php endif; ?>
                </div>
                <!-- Tombol Keranjang -->
                <a class="cart mobile"
                    href="<?= session()->get('login') ? base_url('/checkout') : base_url('/loginUser') ?>"
                    style="position: relative;">
                    <img class="white" src="<?= base_url('RM-Bersama/public/images/icon/shopping-cart-white.png') ?>"
                        alt="keranjang">
                    <span class="keranjang__badge" style="display: none;">0</span>
                    <img class="orange" src="<?= base_url('RM-Bersama/public/images/icon/shopping-cart.png') ?>"
                        alt="keranjang">
                </a>
            </div>
            <div class="head__ham-menu">
                <button id="show-menu" class="head__button">
                    <span class="head__button__bar"></span>
                    <span class="head__button__bar"></span>
                    <span class="head__button__bar"></span>
                </button>
            </div>
        </nav>
    </header>
    <main>
        <section class="produk">
            <div class="produk__banner">
                <div class="container">
                    <div class="produk__wrapper">
                        <div class="produk__overlay"></div>
                        <div class="produk__content">
                            <div class="produk__title">
                                <h1>RUMAH MAKAN BERSAMA</h1>
                                <h2>PRODUK KAMI</h2>
                                <h3>Nikmati Lezatnya Hidangan Kambing & Paket Aqiqah Terbaik!.</h3>
                            </div>
                            <div class="produk__btn">
                                <a href="#" class="produk__btn__link">Pesan Sekarang</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="menu">
            <div class="menu__container">
                <div class="menu__wrapper">
                    <div class="menu__title">
                        <h1 class="absolute">Product</h1>
                        <h2>Produk RM. Bersama</h2>
                        <p>Kami menyediakan berbagai olahan daging kambing berkualitas dengan cita rasa khas.</p>
                    </div>
                    <div class="menu__content">
                        <div class="menu__content__food">
                            <div class="menu__content__title">
                                <h3>Menu Masakan Olahan Kambing</h3>
                            </div>
                            <div class="menu__content__caraousel">
                                <div class="menu__content__slider1">
                                    <?php foreach ($daftarMenu as $makanan): ?>
                                        <div class="menu__content__item">
                                            <div class="menu__content__images">
                                                <img src="<?= base_url('uploads/' . $makanan['foto_menu']) ?>"
                                                    alt="<?= $makanan['nama_menu'] ?>">
                                            </div>
                                            <div class="menu__content__desc">
                                                <h3><?= $makanan['nama_menu'] ?></h3>
                                                <p>Rp <?= number_format($makanan['harga']) ?></p>
                                                <p><?= $makanan['menu_desc'] ?></p>
                                                <p><strong>Stok:</strong> <?= $makanan['stok'] ?></p>
                                                <?php if ($makanan['stok'] > 0): ?>
                                                    <button type="button" class="btn-tambah-keranjang"
                                                        data-id="<?= $makanan['id'] ?>" data-nama="<?= $makanan['nama_menu'] ?>"
                                                        data-harga="<?= $makanan['harga'] ?>"
                                                        data-foto="<?= $makanan['foto_menu'] ?>" data-jenis="makanan">
                                                        Tambah Pesanan
                                                    </button>
                                                <?php else: ?>
                                                    <button type="button" class="btn-tambah-keranjang" disabled
                                                        style="background-color: grey; cursor: not-allowed;">
                                                        Stok Habis
                                                    </button>
                                                <?php endif ?>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                                <div class="menu__content__slider2">
                                    <?php foreach ($daftarMenu as $makanan): ?>
                                        <div class="menu__content__item">
                                            <div class="menu__content__images">
                                                <img src="<?= base_url('uploads/' . $makanan['foto_menu']) ?>"
                                                    alt="<?= $makanan['nama_menu'] ?>">
                                            </div>
                                            <div class="menu__content__desc">
                                                <h3><?= $makanan['nama_menu'] ?></h3>
                                                <p>Rp <?= number_format($makanan['harga']) ?></p>
                                                <p><?= $makanan['menu_desc'] ?></p>
                                                <p><strong>Stok:</strong> <?= $makanan['stok'] ?></p>
                                                <?php if ($makanan['stok'] > 0): ?>
                                                    <button type="button" class="btn-tambah-keranjang"
                                                        data-id="<?= $makanan['id'] ?>" data-nama="<?= $makanan['nama_menu'] ?>"
                                                        data-harga="<?= $makanan['harga'] ?>"
                                                        data-foto="<?= $makanan['foto_menu'] ?>" data-jenis="makanan">
                                                        Tambah Pesanan
                                                    </button>
                                                <?php else: ?>
                                                    <button type="button" class="btn-tambah-keranjang" disabled
                                                        style="background-color: grey; cursor: not-allowed;">
                                                        Stok Habis
                                                    </button>
                                                <?php endif ?>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                        <div class="menu__content__drink">
                            <h3>Menu Minuman RM. bersama</h3>
                            <div class="menu__content__caraousel">
                                <div class="menu__content__slider1">
                                    <?php foreach ($menuMinuman as $minuman): ?>
                                        <div class="menu__content__item">
                                            <div class="menu__content__images">
                                                <img src="<?= base_url('uploads/' . $minuman['foto_minuman']) ?>"
                                                    alt="<?= $minuman['nama_menuMinuman'] ?>">
                                            </div>
                                            <div class="menu__content__desc">
                                                <h3><?= $minuman['nama_menuMinuman'] ?></h3>
                                                <p>Rp <?= number_format($minuman['harga_minuman']) ?></p>
                                                <p><?= $minuman['menu_descMinuman'] ?></p>
                                                <p><strong>Stok:</strong> <?= $minuman['stok'] ?></p>
                                                <?php if ($minuman['stok'] > 0): ?>
                                                    <button type="button" class="btn-tambah-keranjang"
                                                        data-id="<?= $minuman['id'] ?>"
                                                        data-nama="<?= $minuman['nama_menuMinuman'] ?>"
                                                        data-harga="<?= $minuman['harga_minuman'] ?>"
                                                        data-foto="<?= $minuman['foto_minuman'] ?>" data-jenis="minuman">
                                                        Tambah Pesanan
                                                    </button>
                                                <?php else: ?>
                                                    <button type="button" class="btn-tambah-keranjang" disabled
                                                        style="background-color: grey; cursor: not-allowed;">
                                                        Stok Habis
                                                    </button>
                                                <?php endif ?>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                                <div class="menu__content__slider2">
                                    <?php foreach ($menuMinuman as $minuman): ?>
                                        <div class="menu__content__item">
                                            <div class="menu__content__images">
                                                <img src="<?= base_url('uploads/' . $minuman['foto_minuman']) ?>"
                                                    alt="<?= $minuman['nama_menuMinuman'] ?>">
                                            </div>
                                            <div class="menu__content__desc">
                                                <h3><?= $minuman['nama_menuMinuman'] ?></h3>
                                                <p>Rp <?= number_format($minuman['harga_minuman']) ?></p>
                                                <p><?= $minuman['menu_descMinuman'] ?></p>
                                                <p><strong>Stok:</strong> <?= $minuman['stok'] ?></p>
                                                <?php if ($minuman['stok'] > 0): ?>
                                                    <button type="button" class="btn-tambah-keranjang"
                                                        data-id="<?= $minuman['id'] ?>"
                                                        data-nama="<?= $minuman['nama_menuMinuman'] ?>"
                                                        data-harga="<?= $minuman['harga_minuman'] ?>"
                                                        data-foto="<?= $minuman['foto_minuman'] ?>" data-jenis="minuman">
                                                        Tambah Pesanan
                                                    </button>
                                                <?php else: ?>
                                                    <button type="button" class="btn-tambah-keranjang" disabled
                                                        style="background-color: grey; cursor: not-allowed;">
                                                        Stok Habis
                                                    </button>
                                                <?php endif ?>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="paket-aqiqah">
            <div class="paket-aqiqah__container">
                <div class="paket-aqiqah__wrapper">
                    <div class="paket-aqiqah__title">
                        <h1 class="absolute">Aqiqah</h1>
                        <h2>Pilihan Paket Aqiqah</h2>
                        <p>Beragam pilihan paket aqiqah dari RM. Bersama, menu yang SEDAP, Setiap masakan terjamin
                            halal, karena RM. Bersama sudah tersertifikasi HALAL-MUI dalam kategori Katering</p>
                    </div>
                    <div class="paket-aqiqah__content">
                        <div class="paket-aqiqah__content__flex" style="justify-content: space-around;">
                            <?php foreach ($paketAqiqah as $aqiqah): ?>
                                <div class="menu__content__item">
                                    <img src="<?= base_url('uploads/' . $aqiqah['foto_aqiqah']) ?>"
                                        alt="<?= $aqiqah['nama_aqiqah'] ?>">
                                    <h3><?= $aqiqah['nama_aqiqah'] ?></h3>
                                    <p>Rp <?= number_format($aqiqah['harga_aqiqah']) ?></p>
                                    <p><?= $aqiqah['desc_aqiqah'] ?></p>
                                    <p><strong>Stok:</strong> <?= $aqiqah['stok'] ?></p>
                                    <?php if ($aqiqah['stok'] > 0): ?>
                                        <button type="button" class="btn-tambah-keranjang" data-id="<?= $aqiqah['id'] ?>"
                                            data-nama="<?= $aqiqah['nama_aqiqah'] ?>"
                                            data-harga="<?= $aqiqah['harga_aqiqah'] ?>"
                                            data-foto="<?= $aqiqah['foto_aqiqah'] ?>" data-jenis="aqiqah">
                                            Tambah Pesanan
                                        </button>
                                    <?php else: ?>
                                        <button type="button" class="btn-tambah-keranjang" disabled
                                            style="background-color: grey; cursor: not-allowed;">
                                            Stok Habis
                                        </button>
                                    <?php endif ?>
                                </div>
                            <?php endforeach; ?>

                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="cta">
            <div class="cta__banner">
                <div class="container">
                    <div class="cta__wrapper">
                        <div class="cta__overlay"></div>
                        <div class="cta__content">
                            <div class="cta__title">
                                <h2>Jadi, Tunggu Apa Lagi?</h2>
                                <p>Pesan aqiqah dan Menu Masakan kambing sekarang di RM. Bersama, mudah dan praktis.</p>
                            </div>
                            <div class="cta__btn">
                                <a href="#" class="cta__btn__link">Pesan Sekarang</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
    <footer class="footer">
        <div class="footer__container container">
            <div class="footer__wrapper">
                <div class="footer__feature">
                    <div class="footer__content">
                        <div class="footer__about">
                            <img src="<?= base_url('RM-Bersama/public/images/logo/bersama.png') ?>" alt="bersama_logo">
                            <p>RM. Bersama menyediakan paket Aqiqah dan menyediakan berbgai macam menu masakan olahan
                                dari daging kambing dan sip antar sampai rumah anda.</p>
                        </div>
                        <div class="footer__information">
                            <div class="footer__information__title">
                                <h3>Informasi</h3>
                            </div>
                            <div class="footer__information__list">
                                <div class="footer__information__item">
                                    <a href="<?= base_url('RM-Bersama/index.html') ?>">Beranda</a>
                                </div>
                                <div class="footer__information__item">
                                    <a href="about.html">Tentang</a>
                                </div>
                                <div class="footer__information__item">
                                    <a href="#">Produk</a>
                                </div>
                                <div class="footer__information__item">
                                    <a href="contact.html">Kontak</a>
                                </div>
                            </div>
                        </div>
                        <div class="footer__contact">
                            <div class="footer__contact__title">
                                <h3>Contact</h3>
                            </div>
                            <div class="footer__contact__item">
                                <div class="footer__contact__txt">
                                    <p>Maps : <span>RM. Bersama</span></p>
                                    <p>Alamat : 7274+R55, Rw. 07, Pangenrejo, Kec. Purworejo, Kabupaten Purworejo, Jawa
                                        Tengah</p>
                                    <p>Telepon : 0813 9279 8298</p>
                                    <p>Buka Senin - Minggu : 08.00 - 17.00</p>
                                </div>
                            </div>
                            <div class="footer__contact__sosmed">
                                <a href="" class="footer__contact__url instagram">
                                    <i class="fa fa-instagram" aria-hidden="true"></i>
                                </a>
                                <a href="" class="footer__contact__url youtube">
                                    <i class="fa fa-youtube" aria-hidden="true"></i>
                                </a>
                                <a href="" class="footer__contact__url tiktok">
                                    <img src="<?= base_url('RM-Bersama/public/images/icon/tik-tok.png') ?>"
                                        alt="tik-tok">
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer__copyright">
            <p>© All right reserved By Indraprasta RM. Bersama 2025</p>
            <a href="" alt="whatsapps"></a>
        </div>
    </footer>
    <div id='cursor'></div>
    <div id='pointer'></div>
    <div id="" class="toast-sukses"></div>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.5.8/slick.min.js">
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Swiper/3.4.1/js/swiper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="<?= base_url('RM-Bersama/public/style/js/script.js') ?>"></script>

    <script>
        $(document).ready(function () {
            $('.btn-tambah-keranjang').click(function () {
                let tombol = $(this);

                // Ambil data dari atribut tombol
                let data = {
                    id: tombol.data('id'),
                    nama: tombol.data('nama'),
                    harga: tombol.data('harga'),
                    foto: tombol.data('foto'),
                    jenis: tombol.data('jenis')
                };

                $.ajax({
                    url: '<?= base_url('/tambah-ke-keranjang') ?>',
                    method: 'POST',
                    data: data,
                    success: function (res) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: 'Produk berhasil ditambahkan ke keranjang!',
                            showConfirmButton: false,
                            timer: 1500
                        });

                        updateKeranjangBadge();
                    },
                    error: function () {
                        Swal.fire({
                            icon: 'error',
                            title: 'Oops!',
                            text: 'Gagal menambahkan produk!',
                        });
                    }
                });
            });

            function updateKeranjangBadge() {
                $.get('<?= base_url("/keranjang/jumlah") ?>', function (res) {
                    if (res.jumlah > 0) {
                        $('.keranjang__badge').text(res.jumlah).show();
                    } else {
                        $('.keranjang__badge').hide();
                    }
                });
            }

            updateKeranjangBadge();
        });
    </script>
</body>

</html>