<!-- app/Views/homeUser/profile.php -->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Edit Profil</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="https://fonts.googleapis.com/css?family=Poppins:100,200,300,400,500,600,700,800,900" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Great+Vibes&amp;display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.5.8/slick.min.css">
    <link rel="stylesheet" type="text/css"
        href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.5.8/slick-theme.min.css" />
    <link rel="stylesheet" href="<?= base_url('RM-Bersama/public/style/scss/index.css') ?>">
</head>

<body>
    <header class="header">
        <div class="header__nav">
            <a href="<?= base_url('/homeUser/home') ?>" type="button" name="left-arrow" class="header__back-button">
                <i class="fa fa-arrow-left" aria-hidden="true"></i>
            </a>
        </div>
    </header>
    <div class="sign-up">
        <div class="sign-up__banner">
            <div class="sign-up__container">
                <div class="sign-up__wrapper">
                    <div class="sign-up__content" style="background-color: #a0a3a3;">
                        <div class="sign-up__content__box" style="margin-top: 80px; margin-bottom: 80px">
                            <div class="sign-up__content__logo">
                                <img src="<?= base_url('RM-Bersama/public/images/logo/bersama.png') ?>" alt="Logo">
                            </div>
                            <div class="sign-up__content__title">
                                <h1>Edit Profil</h1>
                            </div>
                            <!-- FORM 1: Update Profile -->
                            <form class="sign-up__content__form" action="<?= base_url('/homeUser/updateProfile') ?>"
                                method="post" enctype="multipart/form-data">
                                <div class="sign-up__content__group">
                                    <label>Foto Profil</label><br>
                                    <img src="<?= base_url('uploads/' . $user->profil) ?>"
                                        style="width: 100px; height: 100px; border-radius: 50%;"><br><br>
                                    <input class="sign-up__content__control" type="file" name="profil" accept="image/*">
                                </div>
                                <div class="sign-up__content__group">
                                    <label>Username</label>
                                    <input class="sign-up__content__control" type="text" name="username"
                                        value="<?= esc($user->username) ?>" required>
                                </div>
                                <div class="sign-up__content__group">
                                    <label>Nama</label>
                                    <input class="sign-up__content__control" type="text" name="nama"
                                        value="<?= esc($user->nama) ?>" required>
                                </div>
                                <div class="sign-up__content__group">
                                    <label>Email</label>
                                    <input class="sign-up__content__control" type="email" name="email"
                                        value="<?= esc($user->email) ?>" required>
                                </div>
                                <div class="sign-up__content__group">
                                    <label>No HP</label>
                                    <input class="sign-up__content__control" type="text" name="no_hp"
                                        value="<?= esc($user->no_hp) ?>" required>
                                </div>

                                <div class="sign-up__content__group">
                                    <label>Alamat</label>
                                    <textarea class="sign-up__content__control"
                                        name="alamat"><?= esc($user->alamat) ?></textarea>
                                </div>
                                <div class="sign-up__content__group">
                                    <button type="submit" class="sign-up__content__link">Simpan Profil</button>
                                </div>
                            </form>

                            <!-- FORM 2: Ganti Password -->
                            <h3>Ubah Password</h3>
                            <?php if (session()->getFlashdata('password_error')): ?>
                                <p style="color:red;"><?= session()->getFlashdata('password_error') ?></p>
                            <?php endif; ?>
                            <?php if (session()->getFlashdata('password_success')): ?>
                                <p style="color:green;"><?= session()->getFlashdata('password_success') ?></p>
                            <?php endif; ?>

                            <form class="sign-up__content__form" action="<?= base_url('/homeUser/updatePassword') ?>"
                                method="post">
                                <div class="sign-up__content__group">
                                    <label>Password Lama</label>
                                    <div style="position: relative;">
                                        <input class="sign-up__content__control password-input" type="password"
                                            name="old_password" required>
                                        <i class="fa fa-eye toggle-password" aria-hidden="true"
                                            style="position: absolute; top: 50%; right: 10px; transform: translateY(-50%); cursor: pointer;"></i>
                                    </div>
                                </div>
                                <div class="sign-up__content__group">
                                    <label>Password Baru</label>
                                    <div style="position: relative;">
                                        <input class="sign-up__content__control password-input" type="password"
                                            name="new_password" id="new_password" required>
                                        <i class="fa fa-eye toggle-password" aria-hidden="true"
                                            style="position: absolute; top: 50%; right: 10px; transform: translateY(-50%); cursor: pointer;"></i>
                                    </div>
                                    <small id="password-strength" style="color: red; font-size: 12px;"></small>
                                </div>
                                <div class="sign-up__content__group">
                                    <label>Konfirmasi Password Baru</label>
                                    <div style="position: relative;">
                                        <input class="sign-up__content__control password-input" type="password"
                                            name="confirm_password" id="confirm_password" required>
                                        <i class="fa fa-eye toggle-password" aria-hidden="true"
                                            style="position: absolute; top: 50%; right: 10px; transform: translateY(-50%); cursor: pointer;"></i>
                                    </div>
                                    <small id="confirm-msg" style="font-size: 12px;"></small>
                                </div>
                                <div class="sign-up__content__group">
                                    <button type="submit" class="sign-up__content__link">Ubah Password</button>
                                </div>
                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.5.8/slick.min.js">
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Swiper/3.4.1/js/swiper.min.js"></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="<?= base_url('RM-Bersama/public/style/js/script.js') ?>"></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        <?php if (session()->getFlashdata('password_success')): ?>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '<?= session()->getFlashdata('password_success') ?>',
                showConfirmButton: false,
                timer: 2000
            });
        <?php endif; ?>

        <?php if (session()->getFlashdata('password_error')): ?>
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: '<?= session()->getFlashdata('password_error') ?>',
                showConfirmButton: false,
                timer: 2500
            });
        <?php endif; ?>

        <?php if (session()->getFlashdata('sukses')): ?>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '<?= session()->getFlashdata('sukses') ?>',
                showConfirmButton: false,
                timer: 2000
            });
        <?php endif; ?>
        // Toggle password visibility
        $('.toggle-password').on('click', function () {
            let input = $(this).siblings('input');
            let type = input.attr('type') === 'password' ? 'text' : 'password';
            input.attr('type', type);
            $(this).toggleClass('fa-eye fa-eye-slash');
        });
    </script>
</body>

</html>