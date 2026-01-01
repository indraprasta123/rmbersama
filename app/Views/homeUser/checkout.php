<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout Page</title>
    <link rel="stylesheet" href="<?= base_url('RM-Bersama/public/style/scss/index.css') ?>">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<style>
    .alert-box {
        background-color: #fff3cd;
        /* kuning lembut */
        border: 1px solid #ffeeba;
        color: #856404;
        padding: 15px;
        border-radius: 8px;
        font-family: Arial, sans-serif;
        margin: 20px 0;
        text-align: left;
    }

    .alert-box strong {
        display: block;
        font-size: 16px;
        margin-bottom: 8px;
    }

    .alert-box .thanks {
        margin-top: 10px;
        font-weight: bold;
        color: #6c4f00;
    }

    .alert-box p {
        margin: 5px 0;
        line-height: 1.5;
    }

    .co-order__jumlah-btn {
        margin-top: 20px;
        text-align: right;
        display: flex;
        flex-direction: column;
    }

    .co-order__content__jumlah {
        justify-content: unset;
    }

    .co-order__content__jumlah button {
        display: inline-block;
        width: 20px;
        height: 20px;
        background-color: #FFC107;
        color: #fff;
        text-align: center;
        cursor: pointer;
        border: none;
    }

    .co-order__content__accordion {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .co-order__content__right {
        position: relative;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        align-items: end;
    }

    .co-order__content__right button {
        padding: 8px 16px;
        margin-top: 10px;
        background: #dc3545;
        color: white;
        border: none;
        cursor: pointer;
    }

    .co-order__co-btn {
        margin-top: 10px;
        background: #FFC107;
        color: white;
        padding: 12px 24px;
        text-decoration: none;
        display: inline-block;
        border: none;
        cursor: pointer;
    }
</style>

<body>
    <header class="co-header">
        <nav class="co-header__nav">
            <div class="co-header__logo">
                <a href="<?= base_url('/homeUser/home') ?>" class="co-header__logo__link">
                    <img src="<?= base_url('RM-Bersama/public/images/logo/bersama.png') ?>" alt="logo">
                </a>
                <h3>RM. Bersama</h3>
            </div>
            <div class="co-header__menu">
                <div class="co-header__menu__flex">
                    <div class="co-header__menu__item none">
                        <div class="co-header__menu__box">
                            <div class="co-header__menu__circle bold"></div>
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
        <section class="co-order">
            <div class="co-order__wrapper">
                <div class="co-order__title">
                    <h3>Pesanan Saya</h3>
                    <div class="link">
                        <a href="<?= base_url('/homeUser/home') ?>">Beranda</a>
                        <a href="#">Riwayat Pesanan</a>
                        <a href="<?= base_url('homeUser/produk') ?>">Tambah Pesanan</a>
                    </div>
                </div>
                <div class="alert-box">
                    <strong>Ketentuan Pesanan:</strong>
                    <p>1. Maaf, untuk saat ini kami hanya dapat menerima pesanan dengan pengiriman di wilayah
                        <b>Kabupaten
                            Purworejo</b>.
                    </p>
                    <p>2. Pastikan total pesanan Anda minimal <b>Rp100.000</b>. Jika kurang dari Rp100.000, silakan
                        tambahkan
                        produk lain ke keranjang.</p>
                    <p>3. Batas pengiriman hingga pukul <b>17.00 WIB</b>. Pesanan yang masuk setelah pukul 17.00 akan
                        dikirim
                        keesokan harinya. Untuk memastikan pesanan terkirim di hari yang sama, silakan lakukan pemesanan
                        sebelum pukul <b>16.00 WIB</b>.</p>
                    <p>4. Hubungi kami <b>0857 4052 9930</b> untuk informasi yang lebih lanjut.</p>
                    <p class="thanks">Terima Kasih atas Pengertiannya 🙏</p>
                </div>
                <?php if (!empty($keranjang)): ?>
                    <div class="co-order__content">
                        <?php $total = 0; ?>
                        <?php foreach ($keranjang as $row): ?>
                            <?php $subtotal = $row['harga'] * $row['jumlah']; ?>
                            <?php $total += $subtotal; ?>
                            <div data-id="<?= $row['id'] ?>" data-harga="<?= $row['harga'] ?>" class="co-order__content__item">
                                <div class="co-order__content__left">
                                    <img src="<?= base_url('uploads/' . $row['foto']) ?>" alt="produk" width="100">
                                    <div class="co-order__content__desc">
                                        <h3><?= esc($row['nama_produk']) ?></h3>
                                        <div class="co-order__content__accordion">
                                            <p><?= esc($row['jenis']) ?></p>
                                            <div class="co-order__content__jumlah form-jumlah" data-id="<?= $row['id'] ?>">
                                                <button type="button" class="btn-minus">-</button>
                                                <input type="text" value="<?= $row['jumlah'] ?>" class="input-jumlah"
                                                    style="width: 40px; text-align: center;" readonly>
                                                <button type="button" class="btn-plus">+</button>
                                            </div>
                                            <h3>Rp <?= number_format($row['harga'], 0, ',', '.') ?></h3>
                                        </div>
                                    </div>
                                </div>

                                <div class="co-order__content__right">
                                    <h3 class="subtotal">Rp <?= number_format($subtotal, 0, ',', '.') ?></h3>
                                    <button class="btn-hapus"
                                        data-url="<?= base_url('/homeUser/hapusItem/' . $row['id']) ?>">Hapus</button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="co-order__jumlah-btn">
                        <strong>Total: <span id="totalHarga">Rp <?= number_format($total, 0, ',', '.') ?></span></strong>
                        <button class="co-order__co-btn" id="btnCheckout">Lanjut Ke Pembayaran</button>
                    </div>
                <?php else: ?>
                    <h4 class="empty-txt">Keranjang Anda Saat Ini kosong.</h4>
                    <a href="<?= base_url('/homeUser/produk') ?>" class="co-order__co-btn">Belanja Sekarang</a>
                <?php endif; ?>
            </div>
        </section>
    </main>
    <div id='cursor'></div>
    <div id='pointer'></div>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Swiper/3.4.1/js/swiper.min.js"></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="<?= base_url('RM-Bersama/public/style/js/script.js') ?>"></script>
    <script>
        function formatRupiah(angka) {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0
            }).format(angka).replace(",00", "");
        }

        // Ubah jumlah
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
                const row = document.querySelector(`div[data-id="${id}"]`);
                const harga = parseInt(row.dataset.harga);
                const subtotal = harga * jumlah;
                row.querySelector('.subtotal').innerText = formatRupiah(subtotal);

                let total = 0;
                document.querySelectorAll('.co-order__content__item').forEach(r => {
                    const h = parseInt(r.dataset.harga);
                    const j = parseInt(r.querySelector('.input-jumlah').value);
                    total += h * j;
                });
                document.getElementById('totalHarga').innerText = formatRupiah(total);
            }
        });

        // Hapus item
        document.querySelectorAll('.btn-hapus').forEach(button => {
            button.addEventListener('click', function () {
                const url = this.getAttribute('data-url');
                Swal.fire({
                    title: 'Apakah Anda yakin?',
                    text: "Item ini akan dihapus dari keranjang!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Ya, hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = url;
                    }
                });
            });
        });

        // Validasi minimal total 100.000 sebelum lanjut ke pembayaran
        document.getElementById('btnCheckout')?.addEventListener('click', function () {
            let total = 0;
            document.querySelectorAll('.co-order__content__item').forEach(r => {
                const h = parseInt(r.dataset.harga);
                const j = parseInt(r.querySelector('.input-jumlah').value);
                total += h * j;
            });

            if (total < 100000) {
                Swal.fire({
                    icon: 'error',
                    title: 'Minimal Belanja Rp100.000',
                    text: 'Silakan tambahkan pesanan Anda.',
                    showConfirmButton: true
                });
            } else {
                window.location.href = "<?= base_url('/homeUser/pengiriman') ?>";
            }
        });

        // Notifikasi sukses
        <?php if (session()->getFlashdata('success')): ?>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '<?= session()->getFlashdata('success') ?>',
                showConfirmButton: false,
                timer: 2000
            });
        <?php endif; ?>
    </script>
</body>

</html>