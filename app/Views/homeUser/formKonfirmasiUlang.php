<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Upload Ulang Bukti</title>
    <link rel="stylesheet" href="<?= base_url('RM-Bersama/public/style/scss/index.css') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f0f4f8, #d9e4ec);
            margin: 0;
            padding: 0;
        }

        .riwayat-container {
            max-width: 500px;
            background: #fff;
            margin: 80px auto;
            padding: 30px 40px;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            animation: fadeInUp 0.6s ease;
            text-align: center;
        }

        .riwayat-container h2 {
            margin-bottom: 10px;
            font-size: 24px;
            font-weight: 700;
            color: #333;
        }

        .riwayat-container p {
            font-size: 14px;
            color: #666;
            margin-bottom: 25px;
        }

        .upload-box {
            position: relative;
            display: block;
            width: 100%;
            padding: 30px 10px;
            border: 2px dashed #FFC107;
            border-radius: 10px;
            background: #fffef8;
            cursor: pointer;
            transition: border-color 0.3s ease, background 0.3s ease;
            margin-bottom: 20px;
        }

        .upload-box:hover {
            border-color: #ff9800;
            background: #fff9e6;
        }

        .upload-box input[type="file"] {
            position: absolute;
            opacity: 0;
            cursor: pointer;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
        }

        .upload-icon,
        .check-icon {
            font-size: 50px;
            color: #FFC107;
            transition: opacity 0.3s ease;
        }

        .upload-icon {
            animation: pulse 1.5s infinite;
        }

        .check-icon {
            display: none;
            color: #28a745;
            animation: scaleIn 0.5s ease forwards;
        }

        .upload-text {
            font-size: 13px;
            color: #777;
            margin-top: 8px;
        }

        @keyframes pulse {
            0% {
                transform: scale(1);
                opacity: 1;
            }

            50% {
                transform: scale(1.15);
                opacity: 0.85;
            }

            100% {
                transform: scale(1);
                opacity: 1;
            }
        }

        @keyframes scaleIn {
            from {
                transform: scale(0);
                opacity: 0;
            }

            to {
                transform: scale(1);
                opacity: 1;
            }
        }

        .btn-invoice {
            display: inline-block;
            background: #FFC107;
            color: #000;
            padding: 10px 18px;
            border: 2px solid #FFC107;
            border-radius: 8px;
            font-weight: 600;
            font-size: 14px;
            letter-spacing: 0.5px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            margin-top: 20px;
        }

        .btn-invoice:hover {
            background: #fff;
            color: #000;
            border-color: #FFC107;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(255, 193, 7, 0.3);
        }

        .preview-img {
            max-width: 100%;
            max-height: 250px;
            margin-top: 15px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            display: none;
            animation: fadeIn 0.4s ease-in-out;
        }

        @keyframes fadeInUp {
            0% {
                opacity: 0;
                transform: translateY(30px);
            }

            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: scale(0.95);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }
    </style>
</head>

<body>
    <div class="riwayat-container">
        <h2>Upload Bukti Tambahan</h2>
        <p>Silakan upload kekurangan bukti transfer Anda:</p>

        <form method="post" action="<?= base_url('/konfirmasi/uploadUlang/' . $transaksi->id) ?>"
            enctype="multipart/form-data">

            <label class="upload-box">
                <i class="fa-solid fa-camera upload-icon" id="uploadIcon"></i>
                <i class="fa-solid fa-circle-check check-icon" id="checkIcon"></i>
                <div class="upload-text">Klik atau tarik gambar ke sini</div>
                <input type="file" name="bukti_ulang" id="fileInput" accept="image/*" required>
            </label>

            <img id="preview" class="preview-img" alt="Preview Bukti">

            <button type="submit" class="btn-invoice">Upload</button>
        </form>
    </div>

    <script>
        const fileInput = document.getElementById('fileInput');
        const preview = document.getElementById('preview');
        const uploadIcon = document.getElementById('uploadIcon');
        const checkIcon = document.getElementById('checkIcon');

        fileInput.addEventListener('change', function (event) {
            const file = event.target.files[0];

            if (file) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';

                    // Ganti ikon kamera dengan centang
                    uploadIcon.style.display = 'none';
                    checkIcon.style.display = 'inline-block';
                };
                reader.readAsDataURL(file);
            } else {
                preview.style.display = 'none';
                uploadIcon.style.display = 'inline-block';
                checkIcon.style.display = 'none';
            }
        });
    </script>
</body>

</html>