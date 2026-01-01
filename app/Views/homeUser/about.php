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
    <title>Tentang Page</title>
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
                        <a href="<?= base_url('homeUser/about') ?>" class="head__menu__link hover" id="bold">Tentang</a>
                    </li>
                    <li class="head__menu__item">
                        <a href="<?= base_url('/homeUser/produk') ?>" class="head__menu__link hover">Produk</a>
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
        <section class="about">
            <div class="about__banner">
                <div class="container">
                    <div class="about__wrapper">
                        <div class="about__overlay"></div>
                        <div class="about__content">
                            <div class="about__title">
                                <h1>RUMAH MAKAN BERSAMA</h1>
                                <h2>TENTANG KAMI</h2>
                                <h3>Nikmati Lezatnya Hidangan Kambing & Paket Aqiqah Terbaik!.</h3>
                            </div>
                            <div class="about__btn">
                                <a href="#" class="about__btn__link">Pesan Sekarang</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section>
            <div class="description">
                <div class="description__container">
                    <div class="description__wrapper">
                        <div class="description__title">
                            <h1 class="absolute">Tentang</h1>
                            <h2>Tentang RM. Bersama</h2>
                            <p>RM. Bersama adalah rumah makan spesialis olahan daging kambing dan penyedia layanan
                                aqiqah terbaik,
                                dengan komitmen untuk memberikan kualitas, kehalalan, dan kemudahan bagi pelanggan kami.
                            </p>
                        </div>
                        <div class="description__content">
                            <div class="description__content__images">
                                <img src="<?= base_url('RM-Bersama/public/images/pict/cheff.png') ?>" alt="">
                            </div>
                            <div class="description__content__komitmen">
                                <h3>Komitmen Kami</h3>
                                <p>Sebagai penyedia jasa aqiqah terpercaya, kami memastikan setiap proses penyembelihan,
                                    pengolahan, hingga pengantaran dilakukan sesuai dengan syariat Islam.
                                    Kami menggunakan hewan ternak yang sehat, berkualitas, dan memenuhi standar halal.
                                    Proses penyembelihan dilakukan oleh tenaga ahli yang berpengalaman,
                                    sehingga pelanggan tidak perlu khawatir mengenai keabsahan ibadah aqiqah yang
                                    dijalankan.</p>
                            </div>
                            <div class="description__content__visi-misi">
                                <h3>Visi & Misi</h3>
                                <p>RM. Bersama memiliki visi untuk menjadi rumah makan dan penyedia layanan aqiqah
                                    terbaik di Indonesia, yang tidak hanya menyajikan hidangan berkualitas tinggi,
                                    tetapi juga memberikan pengalaman ibadah yang lebih mudah, nyaman, dan sesuai
                                    syariah bagi setiap keluarga Muslim.
                                    Untuk mewujudkan visi tersebut, kami menjalankan misi dengan memberikan pelayanan
                                    terbaik, menghadirkan olahan daging yang lezat,
                                    menjaga kualitas dan kebersihan setiap proses produksi, serta terus berinovasi agar
                                    layanan kami semakin mudah diakses oleh pelanggan.</p>
                            </div>
                            <div class="description__content__characteristic">
                                <div class="description__content__title">
                                    <h2>Mengapa Memilih RM. Bersama?</h2>
                                </div>
                                <div class="description__content__wrap">
                                    <div class="description__content__flex">
                                        <div class="description__content__item">
                                            <img class="img-orange"
                                                src="<?= base_url('RM-Bersama/public/images/icon/dollar-orange.png') ?>"
                                                alt="Murah">
                                            <img class="img-white"
                                                src="<?= base_url('RM-Bersama/public/images/icon/dollar.png') ?>"
                                                alt="Murah">
                                            <h3>Harga Terjangkau</h3>
                                            <p>Dengan berbagai pilihan paket, kami menyediakan layanan berkualitas
                                                dengan harga yang bersaing.</p>
                                            <img class="img-absolute"
                                                src="<?= base_url('RM-Bersama/public/images/icon/dollar.png') ?>"
                                                alt="Murah">
                                        </div>
                                        <div class="description__content__item">
                                            <img class="img-orange"
                                                src="<?= base_url('RM-Bersama/public/images/icon/guaranteed-orange.png') ?>"
                                                alt="Terjamin">
                                            <img class="img-white"
                                                src="<?= base_url('RM-Bersama/public/images/icon/guaranteed.png') ?>"
                                                alt="Terjamin">
                                            <h3>Kualitas Terjamin</h3>
                                            <p>Kami hanya menggunakan domba/kambing yang sehat dan memenuhi standar
                                                syariah.</p>
                                            <img class="img-absolute"
                                                src="<?= base_url('RM-Bersama/public/images/icon/guaranteed.png') ?>"
                                                alt="Terjamin">
                                        </div>
                                        <div class="description__content__item">
                                            <img class="img-orange"
                                                src="<?= base_url('RM-Bersama/public/images/icon/halal-orange.png') ?>"
                                                alt="Halal">
                                            <img class="img-white"
                                                src="<?= base_url('RM-Bersama/public/images/icon/halal.png') ?>"
                                                alt="Halal">
                                            <h3>Proses Halal</h3>
                                            <p>Penyembelihan dilakukan sesuai dengan tuntunan Islam, memastikan setiap
                                                ibadah aqiqah sah dan berkah.</p>
                                            <img class="img-absolute"
                                                src="<?= base_url('RM-Bersama/public/images/icon/halal.png') ?>"
                                                alt="Halal">
                                        </div>
                                    </div>
                                    <div class="description__content__flex">
                                        <div class="description__content__item">
                                            <img class="img-orange"
                                                src="<?= base_url('RM-Bersama/public/images/icon/hygiene-orange.png') ?>"
                                                alt="Higienis">
                                            <img class="img-white"
                                                src="<?= base_url('RM-Bersama/public/images/icon/hygiene.png') ?>"
                                                alt="Higienis">
                                            <h3>Pengelolaan Higienis</h3>
                                            <p>Daging diolah dengan standar kebersihan tinggi, menjamin makanan yang
                                                sehat dan aman dikonsumsi.</p>
                                            <img class="img-absolute"
                                                src="<?= base_url('RM-Bersama/public/images/icon/hygiene.png') ?>"
                                                alt="Higienis">
                                        </div>
                                        <div class="description__content__item">
                                            <img class="img-orange"
                                                src="<?= base_url('RM-Bersama/public/images/icon/restaurant-orange.png') ?>"
                                                alt="Lezat">
                                            <img class="img-white"
                                                src="<?= base_url('RM-Bersama/public/images/icon/restaurant-white.png') ?>"
                                                alt="Lezat">
                                            <h3>Menu Lezat & Beragam</h3>
                                            <p>Tersedia berbagai menu olahan kambing, mulai dari gulai, sate, tongseng,
                                                hingga kambing guling.</p>
                                            <img class="img-absolute"
                                                src="<?= base_url('RM-Bersama/public/images/icon/restaurant-white.png') ?>"
                                                alt="Lezat">
                                        </div>
                                        <div class="description__content__item">
                                            <img class="img-orange"
                                                src="<?= base_url('RM-Bersama/public/images/icon/delivery-orange.png') ?>"
                                                alt="Siap Antar">
                                            <img class="img-white"
                                                src="<?= base_url('RM-Bersama/public/images/icon/delivery-white.png') ?>"
                                                alt="Siap Antar">
                                            <h3>Siap Antar</h3>
                                            <p>Kami siap mengantarkan pesanan aqiqah dan Makanan Anda dimanapun berada
                                                tepat pada waktunya.</p>
                                            <img class="img-absolute"
                                                src="<?= base_url('RM-Bersama/public/images/icon/delivery-white.png') ?>"
                                                alt="Siap Antar">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="testimonial">
            <div class="testimonial__container">
                <div class="testimonial__wrapper">
                    <div class="testimonial__title">
                        <h1 class="absolute">Testimoni</h1>
                        <h2>Testimoni Pelanggan</h2>
                        <p>Kami telah dipercaya oleh ribuan pelanggan yang puas dengan layanan dan rasa makanan kami.
                            Berikut adalah beberapa testimoni dari pelanggan setia kami</p>
                    </div>
                    <div class="testimonial__content">
                        <div class="testimonial__content__caraousel">
                            <div class="testimonial__content__slider1">
                                <div class="testimonial__content__item">
                                    <div class="testimonial__content__person">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/boy.png') ?>" alt="boy">
                                        <p>Indraprasta</p>
                                    </div>
                                    <div class="testimonial__content__star">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star-orange.png') ?>"
                                            alt="star" class="star-orange">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star-orange.png') ?>"
                                            alt="star" class="star-orange">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star-orange.png') ?>"
                                            alt="star" class="star-orange">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star-orange.png') ?>"
                                            alt="star" class="star-orange">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star-orange.png') ?>"
                                            alt="star" class="star-orange">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star.png') ?>" alt="star"
                                            class="star-white">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star.png') ?>" alt="star"
                                            class="star-white">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star.png') ?>" alt="star"
                                            class="star-white">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star.png') ?>" alt="star"
                                            class="star-white">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star.png') ?>" alt="star"
                                            class="star-white">
                                        <p>2 hari lalu</p>
                                    </div>
                                    <div class="testimonial__content__desc">
                                        <p>Makanannya enak banget! Sate kambingnya empuk, gulainya juga sangat gurih.
                                            Pelayanannya cepat dan ramah!</p>
                                    </div>
                                </div>
                                <div class="testimonial__content__item">
                                    <div class="testimonial__content__person">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/boy.png') ?>" alt="boy">
                                        <p>Prasta Nanda</p>
                                    </div>
                                    <div class="testimonial__content__star">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star-orange.png') ?>"
                                            alt="star" class="star-orange">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star-orange.png') ?>"
                                            alt="star" class="star-orange">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star-orange.png') ?>"
                                            alt="star" class="star-orange">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star-orange.png') ?>"
                                            alt="star" class="star-orange">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star-orange.png') ?>"
                                            alt="star" class="star-orange">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star.png') ?>" alt="star"
                                            class="star-white">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star.png') ?>" alt="star"
                                            class="star-white">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star.png') ?>" alt="star"
                                            class="star-white">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star.png') ?>" alt="star"
                                            class="star-white">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star.png') ?>" alt="star"
                                            class="star-white">
                                        <p>3 hari lalu</p>
                                    </div>
                                    <div class="testimonial__content__desc">
                                        <p>Pesan aqiqah di RM. Bersama sangat praktis! Kambingnya berkualitas, dan
                                            masakannya enak. Pasti pesan lagi!</p>
                                    </div>
                                </div>
                                <div class="testimonial__content__item">
                                    <div class="testimonial__content__person">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/boy.png') ?>" alt="boy">
                                        <p>Tatang Subarjo</p>
                                    </div>
                                    <div class="testimonial__content__star">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star-orange.png') ?>"
                                            alt="star" class="star-orange">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star-orange.png') ?>"
                                            alt="star" class="star-orange">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star-orange.png') ?>"
                                            alt="star" class="star-orange">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star-orange.png') ?>"
                                            alt="star" class="star-orange">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star-orange.png') ?>"
                                            alt="star" class="star-orange">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star.png') ?>" alt="star"
                                            class="star-white">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star.png') ?>" alt="star"
                                            class="star-white">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star.png') ?>" alt="star"
                                            class="star-white">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star.png') ?>" alt="star"
                                            class="star-white">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star.png') ?>" alt="star"
                                            class="star-white">
                                        <p>5 hari lalu</p>
                                    </div>
                                    <div class="testimonial__content__desc">
                                        <p>Saya pesan paket aqiqah di sini dan hasilnya luar biasa. Prosesnya cepat,
                                            dagingnya empuk, dan bumbu rempahnya mantap</p>
                                    </div>
                                </div>
                                <div class="testimonial__content__item">
                                    <div class="testimonial__content__person">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/boy.png') ?>" alt="boy">
                                        <p>Syahrini rini</p>
                                    </div>
                                    <div class="testimonial__content__star">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star-orange.png') ?>"
                                            alt="star" class="star-orange">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star-orange.png') ?>"
                                            alt="star" class="star-orange">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star-orange.png') ?>"
                                            alt="star" class="star-orange">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star-orange.png') ?>"
                                            alt="star" class="star-orange">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star-orange.png') ?>"
                                            alt="star" class="star-orange">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star.png') ?>" alt="star"
                                            class="star-white">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star.png') ?>" alt="star"
                                            class="star-white">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star.png') ?>" alt="star"
                                            class="star-white">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star.png') ?>" alt="star"
                                            class="star-white">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star.png') ?>" alt="star"
                                            class="star-white">
                                        <p>Seminggu lalu</p>
                                    </div>
                                    <div class="testimonial__content__desc">
                                        <p>Kami sekeluarga sangat suka dengan kambing guling dari RM. Bersama. Dagingnya
                                            juicy, tidak bau prengus, dan bumbunya meresap!</p>
                                    </div>
                                </div>
                                <div class="testimonial__content__item">
                                    <div class="testimonial__content__person">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/boy.png') ?>" alt="boy">
                                        <p>Wahyono Syahib</p>
                                    </div>
                                    <div class="testimonial__content__star">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star-orange.png') ?>"
                                            alt="star" class="star-orange">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star-orange.png') ?>"
                                            alt="star" class="star-orange">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star-orange.png') ?>"
                                            alt="star" class="star-orange">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star-orange.png') ?>"
                                            alt="star" class="star-orange">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star-orange.png') ?>"
                                            alt="star" class="star-orange">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star.png') ?>" alt="star"
                                            class="star-white">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star.png') ?>" alt="star"
                                            class="star-white">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star.png') ?>" alt="star"
                                            class="star-white">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star.png') ?>" alt="star"
                                            class="star-white">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star.png') ?>" alt="star"
                                            class="star-white">
                                        <p>2 Minggu lalu</p>
                                    </div>
                                    <div class="testimonial__content__desc">
                                        <p>Paket aqiqah di sini sangat lengkap dan praktis. Harganya terjangkau dengan
                                            kualitas premium. Sangat direkomendasikan</p>
                                    </div>
                                </div>
                                <div class="testimonial__content__item">
                                    <div class="testimonial__content__person">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/boy.png') ?>" alt="boy">
                                        <p>Boy William </p>
                                    </div>
                                    <div class="testimonial__content__star">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star-orange.png') ?>"
                                            alt="star" class="star-orange">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star-orange.png') ?>"
                                            alt="star" class="star-orange">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star-orange.png') ?>"
                                            alt="star" class="star-orange">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star-orange.png') ?>"
                                            alt="star" class="star-orange">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star-orange.png') ?>"
                                            alt="star" class="star-orange">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star.png') ?>" alt="star"
                                            class="star-white">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star.png') ?>" alt="star"
                                            class="star-white">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star.png') ?>" alt="star"
                                            class="star-white">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star.png') ?>" alt="star"
                                            class="star-white">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star.png') ?>" alt="star"
                                            class="star-white">
                                        <p>Sebulan lalu</p>
                                    </div>
                                    <div class="testimonial__content__desc">
                                        <p>Saya baru pertama kali mencoba tongseng di sini, dan rasanya luar biasa!
                                            Kuahnya gurih, dagingnya empuk, benar-benar lezat!</p>
                                    </div>
                                </div>
                            </div>
                            <div class="testimonial__content__slider2">
                                <div class="testimonial__content__item">
                                    <div class="testimonial__content__person">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/boy.png') ?>" alt="boy">
                                        <p>Indraprasta</p>
                                    </div>
                                    <div class="testimonial__content__star">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star-orange.png') ?>"
                                            alt="star" class="star-orange">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star-orange.png') ?>"
                                            alt="star" class="star-orange">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star-orange.png') ?>"
                                            alt="star" class="star-orange">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star-orange.png') ?>"
                                            alt="star" class="star-orange">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star-orange.png') ?>"
                                            alt="star" class="star-orange">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star.png') ?>" alt="star"
                                            class="star-white">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star.png') ?>" alt="star"
                                            class="star-white">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star.png') ?>" alt="star"
                                            class="star-white">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star.png') ?>" alt="star"
                                            class="star-white">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star.png') ?>" alt="star"
                                            class="star-white">
                                        <p>2 hari lalu</p>
                                    </div>
                                    <div class="testimonial__content__desc">
                                        <p>Makanannya enak banget! Sate kambingnya empuk, gulainya juga sangat gurih.
                                            Pelayanannya cepat dan ramah!</p>
                                    </div>
                                </div>
                                <div class="testimonial__content__item">
                                    <div class="testimonial__content__person">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/boy.png') ?>" alt="boy">
                                        <p>Prasta Nanda</p>
                                    </div>
                                    <div class="testimonial__content__star">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star-orange.png') ?>"
                                            alt="star" class="star-orange">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star-orange.png') ?>"
                                            alt="star" class="star-orange">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star-orange.png') ?>"
                                            alt="star" class="star-orange">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star-orange.png') ?>"
                                            alt="star" class="star-orange">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star-orange.png') ?>"
                                            alt="star" class="star-orange">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star.png') ?>" alt="star"
                                            class="star-white">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star.png') ?>" alt="star"
                                            class="star-white">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star.png') ?>" alt="star"
                                            class="star-white">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star.png') ?>" alt="star"
                                            class="star-white">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star.png') ?>" alt="star"
                                            class="star-white">
                                        <p>3 hari lalu</p>
                                    </div>
                                    <div class="testimonial__content__desc">
                                        <p>Pesan aqiqah di RM. Bersama sangat praktis! Kambingnya berkualitas, dan
                                            masakannya enak. Pasti pesan lagi!</p>
                                    </div>
                                </div>
                                <div class="testimonial__content__item">
                                    <div class="testimonial__content__person">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/boy.png') ?>" alt="boy">
                                        <p>Tatang Subarjo</p>
                                    </div>
                                    <div class="testimonial__content__star">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star-orange.png') ?>"
                                            alt="star" class="star-orange">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star-orange.png') ?>"
                                            alt="star" class="star-orange">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star-orange.png') ?>"
                                            alt="star" class="star-orange">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star-orange.png') ?>"
                                            alt="star" class="star-orange">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star-orange.png') ?>"
                                            alt="star" class="star-orange">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star.png') ?>" alt="star"
                                            class="star-white">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star.png') ?>" alt="star"
                                            class="star-white">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star.png') ?>" alt="star"
                                            class="star-white">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star.png') ?>" alt="star"
                                            class="star-white">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star.png') ?>" alt="star"
                                            class="star-white">
                                        <p>5 hari lalu</p>
                                    </div>
                                    <div class="testimonial__content__desc">
                                        <p>Saya pesan paket aqiqah di sini dan hasilnya luar biasa. Prosesnya cepat,
                                            dagingnya empuk, dan bumbu rempahnya mantap</p>
                                    </div>
                                </div>
                                <div class="testimonial__content__item">
                                    <div class="testimonial__content__person">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/boy.png') ?>" alt="boy">
                                        <p>Syahrini rini</p>
                                    </div>
                                    <div class="testimonial__content__star">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star-orange.png') ?>"
                                            alt="star" class="star-orange">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star-orange.png') ?>"
                                            alt="star" class="star-orange">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star-orange.png') ?>"
                                            alt="star" class="star-orange">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star-orange.png') ?>"
                                            alt="star" class="star-orange">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star-orange.png') ?>"
                                            alt="star" class="star-orange">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star.png') ?>" alt="star"
                                            class="star-white">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star.png') ?>" alt="star"
                                            class="star-white">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star.png') ?>" alt="star"
                                            class="star-white">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star.png') ?>" alt="star"
                                            class="star-white">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star.png') ?>" alt="star"
                                            class="star-white">
                                        <p>Seminggu lalu</p>
                                    </div>
                                    <div class="testimonial__content__desc">
                                        <p>Kami sekeluarga sangat suka dengan kambing guling dari RM. Bersama. Dagingnya
                                            juicy, tidak bau prengus, dan bumbunya meresap!</p>
                                    </div>
                                </div>
                                <div class="testimonial__content__item">
                                    <div class="testimonial__content__person">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/boy.png') ?>" alt="boy">
                                        <p>Wahyono Syahib</p>
                                    </div>
                                    <div class="testimonial__content__star">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star-orange.png') ?>"
                                            alt="star" class="star-orange">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star-orange.png') ?>"
                                            alt="star" class="star-orange">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star-orange.png') ?>"
                                            alt="star" class="star-orange">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star-orange.png') ?>"
                                            alt="star" class="star-orange">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star-orange.png') ?>"
                                            alt="star" class="star-orange">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star.png') ?>" alt="star"
                                            class="star-white">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star.png') ?>" alt="star"
                                            class="star-white">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star.png') ?>" alt="star"
                                            class="star-white">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star.png') ?>" alt="star"
                                            class="star-white">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star.png') ?>" alt="star"
                                            class="star-white">
                                        <p>2 Minggu lalu</p>
                                    </div>
                                    <div class="testimonial__content__desc">
                                        <p>Paket aqiqah di sini sangat lengkap dan praktis. Harganya terjangkau dengan
                                            kualitas premium. Sangat direkomendasikan</p>
                                    </div>
                                </div>
                                <div class="testimonial__content__item">
                                    <div class="testimonial__content__person">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/boy.png') ?>" alt="boy">
                                        <p>Boy William </p>
                                    </div>
                                    <div class="testimonial__content__star">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star-orange.png') ?>"
                                            alt="star" class="star-orange">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star-orange.png') ?>"
                                            alt="star" class="star-orange">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star-orange.png') ?>"
                                            alt="star" class="star-orange">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star-orange.png') ?>"
                                            alt="star" class="star-orange">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star-orange.png') ?>"
                                            alt="star" class="star-orange">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star.png') ?>" alt="star"
                                            class="star-white">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star.png') ?>" alt="star"
                                            class="star-white">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star.png') ?>" alt="star"
                                            class="star-white">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star.png') ?>" alt="star"
                                            class="star-white">
                                        <img src="<?= base_url('RM-Bersama/public/images/icon/star.png') ?>" alt="star"
                                            class="star-white">
                                        <p>Sebulan lalu</p>
                                    </div>
                                    <div class="testimonial__content__desc">
                                        <p>Saya baru pertama kali mencoba tongseng di sini, dan rasanya luar biasa!
                                            Kuahnya gurih, dagingnya empuk, benar-benar lezat!</p>
                                    </div>
                                </div>
                            </div>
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
                                    <a href="<?= base_url('../index.html') ?>">Beranda</a>
                                </div>
                                <div class="footer__information__item">
                                    <a href="about.html')?>">Tentang</a>
                                </div>
                                <div class="footer__information__item">
                                    <a href="produk.html')?>">Produk</a>
                                </div>
                                <div class="footer__information__item">
                                    <a href="contact.html')?>">Kontak</a>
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
    <script type="text/javascript"
        src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.5.8/slick.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Swiper/3.4.1/js/swiper.min.js"></script>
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