<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informasi Tiket Wisata</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            background: linear-gradient(135deg, #00c6ff, #0072ff);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            color: #333;
        }

        .card {
            background: #ffffff;
            width: 380px;
            padding: 28px;
            border-radius: 15px;
            box-shadow: 0px 8px 25px rgba(0, 0, 0, 0.15);
            text-align: center;
            animation: fadeSlide 0.5s ease-out;
        }

        @keyframes fadeSlide {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        h2 {
            margin-bottom: 15px;
            color: #005fcc;
        }

        p {
            font-size: 18px;
            margin: 10px 0;
        }

        .button {
            margin-top: 20px;
            display: inline-block;
            padding: 12px 18px;
            background: #007bff;
            color: white;
            font-size: 16px;
            text-decoration: none;
            border-radius: 8px;
            transition: 0.2s ease-in-out;
        }

        .button:hover {
            background: #0056cc;
            transform: scale(1.05);
        }

        b {
            color: #e60000;
        }
    </style>
</head>
<body>
    <div class="card">
        <h2>🎫 Informasi Tiket Wisata</h2>
        <p>Tempat Wisata: <b>{{ $tempat ?? 'Tidak ada data' }}</b></p>
        <p>Harga Tiket: <b>Rp {{ number_format($harga ?? 0, 0, ',', '.') }}</b></p>
        <a href="/" class="button">🏠 Kembali ke Beranda</a>
    </div>
</body>
</html>
