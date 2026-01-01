<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Informasi Pengiriman</title>
    <link rel="stylesheet" href="<?= base_url('RM-Bersama/public/style/scss/index.css') ?>">

    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f8f9fa;
            padding: 30px;
        }

        .container {
            max-width: 700px;
            margin: 0 auto;
            background-color: white;
            border-radius: 8px;
            padding: 25px 30px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #343a40;
        }

        label {
            font-weight: bold;
            display: block;
            margin-top: 15px;
            margin-bottom: 5px;
        }

        input[type="text"],
        textarea,
        select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ced4da;
            border-radius: 4px;
            margin-bottom: 10px;
            box-sizing: border-box;
        }

        textarea {
            resize: vertical;
        }

        button {
            width: 100%;
            background-color: #ffc107;
            color: white;
            border: none;
            padding: 12px;
            font-size: 16px;
            cursor: pointer;
            margin-top: 20px;
            border-radius: 5px;
            transition: background 0.3s;
        }

        button:hover {
            background-color: #e0a800;
        }

        .total-section {
            margin-top: 20px;
            background-color: #f1f3f5;
            padding: 15px;
            border-radius: 6px;
        }

        #map {
            height: 400px;
            width: 100%;
            margin-bottom: 15px;
        }
    </style>
</head>

<body>
    <div class="container">
        <h2>Informasi Pengiriman</h2>

        <form action="<?= base_url('homeUser/pengiriman/simpan') ?>" method="post">
            <label>Nama Lengkap:</label>
            <input type="text" name="nama" required>

            <label>No HP:</label>
            <input type="text" name="no_hp" required>

            <label>Kecamatan:</label>
            <select name="kecamatan_id" id="kecamatan" required>
                <option value="">-- Pilih Kecamatan --</option>
                <?php foreach ($kecamatan as $k): ?>
                    <option value="<?= $k['id'] ?>" data-ongkir="<?= $k['ongkir'] ?>">
                        <?= $k['nama_kecamatan'] ?> (Rp <?= number_format($k['ongkir'], 0, ',', '.') ?>)
                    </option>
                <?php endforeach; ?>
            </select>

            <label>Kelurahan / Desa:</label>
            <select name="desa_id" id="desa" required>
                <option value="">-- Pilih Desa --</option>
            </select>

            <input type="hidden" name="ongkir" id="inputOngkir" value="0">

            <label>Detail Alamat :</label>
            <textarea name="alamat" rows="3" required></textarea>

            <label>Pilih Lokasi di Peta:</label>
            <div id="map"></div>
            <input type="hidden" name="latitude" id="latitude" required>
            <input type="hidden" name="longitude" id="longitude" required>

            <div class="total-section">
                <h3>Total Produk: Rp <?= number_format($total, 0, ',', '.') ?></h3>
                <h3>Ongkir: <span id="ongkirDisplay">Rp 0</span></h3>
                <h3>Total Bayar: <span id="totalBayarDisplay">Rp <?= number_format($total, 0, ',', '.') ?></span></h3>
            </div>

            <button type="submit">Lanjut ke Pembayaran</button>
        </form>
    </div>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    <script>
        const totalProduk = <?= $total ?>;

        // Dropdown kecamatan -> desa
        $('#kecamatan').on('change', function () {
            let id = $(this).val();
            let ongkir = $('option:selected', this).data('ongkir') || 0;

            $('#ongkirDisplay').text('Rp ' + new Intl.NumberFormat('id-ID').format(ongkir));
            $('#totalBayarDisplay').text('Rp ' + new Intl.NumberFormat('id-ID').format(totalProduk + ongkir));
            $('#inputOngkir').val(ongkir);

            $('#desa').addClass('loading').html('<option value="">Memuat...</option>');

            if (id) {
                $.getJSON('<?= base_url("homeUser/pengiriman/desa") ?>/' + id, function (data) {
                    let options = '<option value="">-- Pilih Desa --</option>';
                    data.forEach(function (item) {
                        options += `<option value="${item.id}">${item.nama_desa}</option>`;
                    });
                    $('#desa').html(options).removeClass('loading');
                });
            }
        });

        // Leaflet Map
        var map = L.map('map').setView([-7.6821, 110.0081], 13); // Koordinat default
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        var marker = L.marker([-7.6821, 110.0081], { draggable: true }).addTo(map);
        // Update koordinat saat marker dipindah
        marker.on('dragend', function (e) {
            var latLng = marker.getLatLng();
            document.getElementById('latitude').value = latLng.lat;
            document.getElementById('longitude').value = latLng.lng;
        });

        // Update marker saat klik di peta
        map.on('click', function (e) {
            marker.setLatLng(e.latlng);
            document.getElementById('latitude').value = e.latlng.lat;
            document.getElementById('longitude').value = e.latlng.lng;
        });

        // Set awal koordinat di hidden input
        document.getElementById('latitude').value = marker.getLatLng().lat;
        document.getElementById('longitude').value = marker.getLatLng().lng;
    </script>
</body>

</html>