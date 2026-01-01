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
    <title>Contact Page</title>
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
                        <a href="<?= base_url('/homeUser/produk') ?>" class="head__menu__link hover">Produk</a>
                    </li>
                    <li class="head__menu__item">
                        <a href="<?= base_url('homeUser/contact') ?>" class="head__menu__link hover"
                            id="bold">Kontak</a>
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
                <div class="head__ham-menu">
                    <button id="show-menu" class="head__button">
                        <span class="head__button__bar"></span>
                        <span class="head__button__bar"></span>
                        <span class="head__button__bar"></span>
                    </button>
                </div>
            </div>
        </nav>
    </header>
    <main>
        <section class="contact">
            <div class="contact__banner">
                <div class="container">
                    <div class="contact__wrapper">
                        <div class="contact__overlay"></div>
                        <div class="contact__content">
                            <div class="contact__title">
                                <h1>RUMAH MAKAN BERSAMA</h1>
                                <h2>KONTAK KAMI</h2>
                                <h3>Nikmati Lezatnya Hidangan Kambing & Paket Aqiqah Terbaik!.</h3>
                            </div>
                            <div class="contact__btn">
                                <a href="#" class="contact__btn__link">Pesan Sekarang</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="location">
            <div class="location__container">
                <div class="location__wrapper">
                    <div class="location__title">
                        <h1 class="absolute">Location</h1>
                        <h2>Lokasi RM. Bersama</h2>
                    </div>
                    <div class="location__content">
                        <div class="location__content__maps">
                            <iframe
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2094.2970477986123!2d110.00562685097933!3d-7.735990635369255!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7ae9bfe762c193%3A0xaca3984e0f7ad18!2sCluster%20Pangenrejo%20Regency!5e0!3m2!1sid!2sid!4v1739860074089!5m2!1sid!2sid"
                                width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>
                        <div class="location__content__desc">
                            <img class="white" src="<?= base_url('RM-Bersama/public/images/icon/map-white.png') ?>"
                                alt="map">
                            <img class="orange" src="<?= base_url('RM-Bersama/public/images/icon/map.png') ?>"
                                alt="map">
                            <h3>Kabupaten Purworejo (Dapur Operasional)</h3>
                            <p>Kota Purworejo - Kebumen - Magelang - Wates</p>
                            <img class="img-absolute"
                                src="<?= base_url('RM-Bersama/public/images/icon/map-white.png') ?>" alt="map">
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="information">
            <div class="information__container">
                <div class="information__wrapper">
                    <div class="information__content">
                        <div class="information__content__item">
                            <img class="orange" src="<?= base_url('RM-Bersama/public/images/icon/store-orange.png') ?>"
                                alt="store">
                            <img class="white" src="<?= base_url('RM-Bersama/public/images/icon/store.png') ?>"
                                alt="store">
                            <h3>RM. Bersama</h3>
                            <p>7274+R55, Rw. 07, Pangenrejo, Kec. Purworejo, Kabupaten Purworejo, Jawa Tengah</p>
                            <img class="img-absolute" src="<?= base_url('RM-Bersama/public/images/icon/store.png') ?>"
                                alt="store">
                        </div>
                        <div class="information__content__item">
                            <img class="orange" src="<?= base_url('RM-Bersama/public/images/icon/email-orange.png') ?>"
                                alt="email">
                            <img class="white" src="<?= base_url('RM-Bersama/public/images/icon/email.png') ?>"
                                alt="email">
                            <h3>Email Us</h3>
                            <p>rmbersama@gmail.com</p>
                            <img class="img-absolute" src="<?= base_url('RM-Bersama/public/images/icon/email.png') ?>"
                                alt="email">
                        </div>
                        <div class="information__content__item">
                            <img class="orange"
                                src="<?= base_url('RM-Bersama/public/images/icon/Whatsapp-orange.png') ?>"
                                alt="Whatsapp">
                            <img class="white" src="<?= base_url('RM-Bersama/public/images/icon/Whatsapp.png') ?>"
                                alt="Whatsapp">
                            <h3>WhatsApp Us</h3>
                            <p>Hubungi CS : 0857 4052 9930</p>
                            <img class="img-absolute"
                                src="<?= base_url('RM-Bersama/public/images/icon/Whatsapp.png') ?>" alt="Whatsapp">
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
                                    <a href="produk.html">Layanan</a>
                                </div>
                                <div class="footer__information__item">
                                    <a href="#">Kontak</a>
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
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.5.8/slick.min.js">
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Swiper/3.4.1/js/swiper.min.js"></script>
    <!-- SweetAlert2 -->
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