<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= base_url('RM-Bersama/public/style/scss/index.css') ?>">
    <title>Page Konfirmasi</title>
    <style>
        /* Efek animasi halaman */
        body {
            animation: pageFadeIn 0.6s ease;
        }

        @keyframes pageFadeIn {
            from {
                opacity: 0;
                transform: translateY(15px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Container */
        .confirmation {
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
            min-height: 100vh;
            padding: 50px 20px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .confirmation__wrapper {
            background: #fff;
            border-radius: 15px;
            padding: 30px;
            width: 100%;
            max-width: 600px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            animation: fadeIn 0.6s ease;
        }

        .confirmation__title h2 {
            text-align: center;
            font-size: 28px;
            margin-bottom: 25px;
            color: #343a40;
        }

        /* Form fields */
        .confirmation__item {
            margin-bottom: 20px;
        }

        .confirmation__item label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            color: #495057;
        }

        .confirmation__item input[type="text"],
        .confirmation__item input[type="file"] {
            width: 100%;
            padding: 10px 12px;
            border-radius: 8px;
            border: 1px solid #ced4da;
            font-size: 15px;
            transition: all 0.3s ease;
        }

        .confirmation__item input:focus {
            outline: none;
            border-color: #4dabf7;
            box-shadow: 0 0 8px rgba(77, 171, 247, 0.3);
        }

        /* Animasi getar */
        .shake {
            animation: shakeAnim 0.4s ease;
        }

        @keyframes shakeAnim {

            0%,
            100% {
                transform: translateX(0);
            }

            20%,
            60% {
                transform: translateX(-6px);
            }

            40%,
            80% {
                transform: translateX(6px);
            }
        }

        /* Button */
        .payment__btn-next {
            color: white;
            display: inline-block;
            width: 100%;
            padding: 12px;
            background: #FFC107;
            font-size: 16px;
            font-weight: 600;
            border: 2px solid #FFC107;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .payment__btn-next:hover {
            background: white;
            color: #FFC107;
            border: 2px solid #FFC107;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 193, 7, 0.3);
        }

        /* Calendar styling */
        .calendar {
            margin-top: 10px;
            border-radius: 10px;
            border: 1px solid #dee2e6;
            padding: 10px;
            background: #f8f9fa;
        }

        .confirmation-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .confirmation-header button {
            background: #4dabf7;
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 6px;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .confirmation-header button:hover {
            background: #228be6;
        }

        .days {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 6px;
            margin-top: 10px;
        }

        .days div {
            padding: 8px;
            text-align: center;
            background: white;
            border-radius: 6px;
            cursor: pointer;
            transition: background 0.2s ease;
        }

        .days div:hover {
            background: #ffeeba;
        }

        /* Animations */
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
    </style>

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
                    <div class="co-header__menu__item none">
                        <div class="co-header__menu__box">
                            <div class="co-header__menu__circle"></div>
                            <p>Pengiriman</p>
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
                            <div class="co-header__menu__circle bold"></div>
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

    <section class="confirmation">
        <div class="confirmation__wrapper">
            <div class="confirmation__title">
                <h2>Konfirmasi Pembayaran</h2>
            </div>

            <div class="confirmation__box">
                <form class="confirmation__form" action="<?= base_url('/konfirmasi/simpan') ?>" method="post"
                    enctype="multipart/form-data">
                    <input type="hidden" name="transaksi_id" value="<?= $id ?>">

                    <div class="confirmation__item">
                        <label for="nama">Nama Pemilik Rekening</label>
                        <input type="text" name="pemilik-rekening" placeholder="Nama Rekening" required>
                    </div>

                    <div class="confirmation__item">
                        <label for="transfer_ke">Transfer Ke (Bank)</label>
                        <input type="text" name="transfer_ke" placeholder="Contoh: BCA - 1234567890" required>
                    </div>

                    <div class="confirmation__item">
                        <label for="tanggal">Tanggal Transfer</label>
                        <input type="text" id="dateInput" name="tanggal" placeholder="YYYY-MM-DD" required>
                        <div class="calendar" id="calendar">
                            <div class="confirmation-header">
                                <button id="prevBtn" type="button">&lt;</button>
                                <h2 id="monthYear">Month Year</h2>
                                <button id="nextBtn" type="button">&gt;</button>
                            </div>
                            <div class="days" id="daysContainer"></div>
                        </div>
                    </div>

                    <div class="confirmation__item">
                        <label for="jumlah">Jumlah Transfer</label>
                        <div style="display: flex; align-items: center;">
                            <span style="margin-right: 5px;">Rp</span>
                            <input type="text" name="jumlah"
                                value="<?= number_format(session()->get('last_total_harga'), 0, ',', '.') ?>" readonly>
                        </div>
                    </div>

                    <div class="confirmation__item">
                        <label for="bukti">Upload Bukti Transfer</label>
                        <input type="file" name="bukti" required>
                    </div>

                    <div class="confirmation__item">
                        <button type="submit" class="payment__btn-next">Kirim Konfirmasi</button>
                    </div>
                </form>
            </div>
        </div>
    </section>
    <div id='cursor'></div>
    <div id='pointer'></div>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Swiper/3.4.1/js/swiper.min.js"></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="<?= base_url('RM-Bersama/public/style/js/script.js') ?>"></script>
    <script src="<?= base_url('RM-Bersama/public/style/js/date-picker.js') ?>"></script>
    <script>
        // Efek shake untuk input kosong saat submit
        document.querySelector(".confirmation__form").addEventListener("submit", function (e) {
            let inputs = this.querySelectorAll("input[required]");
            let hasError = false;

            inputs.forEach(input => {
                if (!input.value.trim()) {
                    hasError = true;
                    input.classList.add("shake");
                    setTimeout(() => input.classList.remove("shake"), 400);
                }
            });

            if (hasError) {
                e.preventDefault(); // stop submit jika ada yang kosong
            }
        });
    </script>

</body>

</html>