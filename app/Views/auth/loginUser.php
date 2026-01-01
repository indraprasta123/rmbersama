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
    <title>Login Page</title>
</head>
<style>
    /* Tombol Google */
    .login__content__link.google-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #fff;
        color: #444;
        border: 1px solid #ddd;
        border-radius: 6px;
        font-weight: 500;
        padding: 10px 15px;
        font-size: 15px;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
    }

    .login__content__link.google-btn:hover {
        background: #f8f9fa;
        border-color: #ccc;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }

    /* Icon Google full color */
    .google-btn i.fa-google {
        background: conic-gradient(from -45deg,
                #ea4335 0deg 90deg,
                #fbbc05 90deg 180deg,
                #34a853 180deg 270deg,
                #4285f4 270deg 360deg);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        margin-right: 8px;
        font-size: 18px;
    }
</style>

<body>
    <header class="header">
        <div class="header__nav">
            <a href="<?= base_url('/homeUser/home') ?>" type="button" name="left-arrow" class="header__back-button">
                <i class="fa fa-arrow-left" aria-hidden="true"></i>
            </a>
        </div>
    </header>
    <div class="login">
        <div class="login__banner">
            <div class="login__container">
                <div class="login__wrapper">
                    <div class="login__caraousel">
                        <div class="login__slider1">
                            <div class="login__item bg1">
                                <div class="login__overlay"></div>
                            </div>
                            <div class="login__item bg2">
                                <div class="login__overlay"></div>
                            </div>
                            <div class="login__item bg3">
                                <div class="login__overlay"></div>
                            </div>
                        </div>
                    </div>
                    <div class="login__content">
                        <div class="login__content__box">
                            <div class="login__content__logo">
                                <img src="<?= base_url('../manual/images/logo/bersama.png') ?>" alt="Logo">
                            </div>
                            <div class="login__content__title">
                                <h1>Login</h1>
                            </div>
                            <?php if (session()->getFlashdata('error')): ?>
                                <p style="color: red;"><?= session()->getFlashdata('error') ?></p>
                            <?php endif; ?>
                            <form method="post" action="/loginUser" class="login__content__form">
                                <div class="login__content__group">
                                    <label>Username</label>
                                    <input class="login__content__control" type="text" name="username" required>
                                </div>
                                <div class="login__content__group">
                                    <label>Password</label>
                                    <input class="login__content__control" type="password" name="password" required>
                                </div>
                                <div class="login__content__group">
                                    <div class="login__content__row">
                                        <a href="">Belum Punya Akun?</a>
                                        <a href="/register">Daftar</a>
                                    </div>
                                    <div class="login__content__group">
                                        <a href="<?= base_url('/login-google') ?>"
                                            class="login__content__link google-btn" style="text-align:center;">
                                            <i class="fa fa-google"></i> Login dengan Google
                                        </a>
                                    </div>

                                    <button class="login__content__link" type="submit">Login</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div id='cursor'></div>
    <div id='pointer'></div>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
    <script type="text/javascript"
        src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.5.8/slick.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Swiper/3.4.1/js/swiper.min.js"></script>
    <script src="<?= base_url('RM-Bersama/public/style/js/script.js') ?>"></script>
</body>

</html>