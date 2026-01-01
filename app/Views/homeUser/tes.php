<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= base_url('RM-Bersama/public/style/scss/index.css') ?>">
    <title>Checkout Page</title>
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
                    <div class="co-header__menu__item">
                        <div class="co-header__menu__box">
                            <div class="co-header__menu__circle bold"></div>
                            <p>Checkout</p>
                        </div>
                        <div class="co-header__menu__row none"></div>
                    </div>
                    <div class="co-header__menu__item none">
                        <div class="co-header__menu__box">
                            <div class="co-header__menu__circle"></div>
                            <p>Payment</p>
                        </div>
                        <div class="co-header__menu__row"></div>
                    </div>
                    <div class="co-header__menu__item none">
                        <div class="co-header__menu__box">
                            <div class="co-header__menu__circle"></div>
                            <p>Review</p>
                        </div>
                    </div>
                </div>
            </div>
        </nav>
    </header>
    <main>
        <section class="co-order">
            <div class="co-order__wrapper">
                <div class="co-order__title">
                    <h3>Pesanan Saya</h3>
                    <div class="link">
                        <a href="#">Beranda</a>
                        <a href="#">Riwayat Pesanan</a>
                    </div>
                </div>
                <?php if (session()->getFlashdata('success')): ?>
                    <p style="color:green"><?= session()->getFlashdata('success') ?></p>
                <?php endif; ?>

                <?php if (!empty($keranjang)): ?>
                    <div class="co-order__content">
                        <?php $total = 0; ?>
                        <?php foreach ($keranjang as $row): ?>
                            <div data-id="<?= $row['id'] ?>" data-harga="<?= $row['harga'] ?> class=" co-order__content__item">
                                <div class="co-order__content__left">
                                    <img src="../public/images/produk/aqiqah/3.Paket-Premium-Nasi-Kebuli-1.jpg" alt="sate">
                                    <div class="co-order__content__desc">
                                        <h3><?= esc($row['nama_produk'] ?? '-') ?></h3>
                                        <div class="co-order__content__accordion">
                                            <button onclick="accordion('acc-section1')" class="acc-btn">
                                                <p><?= esc($row['jenis'] ?? '-') ?></p>
                                                <?php if (!empty($row['foto'])): ?>
                                                    <img id="acc-section1-arrow" class="acc-arrow"
                                                        src="https://www.eurkos.com/assets/arrow_down.svg">
                                                <?php else: ?>
                                                    (tidak ada foto)
                                                <?php endif; ?>
                                            </button>
                                            <h3>Rp <?= number_format($row['harga'] ?? 0, 0, ',', '.') ?></h3>
                                        </div>
                                        <p class="co-order__content__total">1</p>
                                    </div>
                                </div>
                                <div class="co-order__content__right">

                                    <div class="form-jumlah" data-id="<?= $row['id'] ?>">
                                        <button type="button" class="btn-minus">-</button>
                                        <input type="text" value="<?= $row['jumlah'] ?>" class="input-jumlah"
                                            style="width: 40px; text-align: center;" readonly>
                                        <button type="button" class="btn-plus">+</button>
                                    </div>
                                    <h3 class="subtotal">Rp <?= number_format($subtotal) ?></h3>
                                    <!-- <input class="co-order__content__checkbox" type="checkbox" name="checkbox"> -->
                                    <a href="<?= base_url('/homeUser/hapusItem/' . $row['id']) ?>">Hapus</a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <p colspan="5" align="right"><strong>Total</strong></p>
                    <p colspan="2"><strong id="totalHarga">Rp <?= number_format($total) ?></strong></p>
                    <a class="co-order__co-btn" href="payment.html">Checkout</a>
                </div>
            <?php else: ?>
                <p>Keranjang Anda Saat Ini kosong.</p>
                <a href="<?= base_url('/homeUser/produk') ?>">Belanja Sekarang</a>
            <?php endif; ?>
        </section>
    </main>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
    <script type="text/javascript"
        src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.5.8/slick.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Swiper/3.4.1/js/swiper.min.js"></script>
    <!-- <script src="../public/style/js/script.js"></script> -->
    <script>
        function formatRupiah(angka) {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR'
            }).format(angka);
        }

        document.querySelectorAll('.form-jumlah').forEach(form => {
            const id = form.dataset.id;
            const input = form.querySelector('.input-jumlah');
            const minus = form.querySelector('.btn-minus');
            const plus = form.querySelector('.btn-plus');

            minus.addEventListener('click', () => {
                let jumlah = parseInt(input.value);
                if (jumlah > 1) {
                    jumlah--;
                    input.value = jumlah;
                    updateJumlah(id, jumlah);
                }
            });

            plus.addEventListener('click', () => {
                let jumlah = parseInt(input.value);
                jumlah++;
                input.value = jumlah;
                updateJumlah(id, jumlah);
            });

            function updateJumlah(id, jumlah) {
                fetch('<?= base_url("/homeUser/updateJumlahAjax") ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                        'X-CSRF-TOKEN': '<?= csrf_hash() ?>'
                    },
                    body: `id=${id}&jumlah=${jumlah}`
                })
                    .then(res => res.json())
                    .then(res => {
                        if (res.status === 'ok') {
                            updateSubtotal(id, jumlah);
                        } else {
                            alert('Gagal update jumlah!');
                        }
                    })
                    .catch(err => {
                        console.error(err);
                        alert('Error saat update.');
                    });
            }

            function updateSubtotal(id, jumlah) {
                const row = document.querySelector(`tr[data-id="${id}"]`);
                const harga = parseInt(row.dataset.harga);
                const subtotal = harga * jumlah;
                row.querySelector('.subtotal').innerText = formatRupiah(subtotal);

                // Update total
                let total = 0;
                document.querySelectorAll('tr[data-id]').forEach(r => {
                    const h = parseInt(r.dataset.harga);
                    const j = parseInt(r.querySelector('.input-jumlah').value);
                    total += h * j;
                });
                document.getElementById('totalHarga').innerText = formatRupiah(total);
            }
        });
    </script>
</body>

</html>