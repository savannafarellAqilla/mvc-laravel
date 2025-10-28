<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informasi Tiket Wisata</title>
    <style>
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            color: #fff;
            text-align: center;
            overflow: hidden;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: radial-gradient(circle at 50% 20%, #2b1055, #000);
        }

        canvas {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
        }

        .card {
            background: rgba(255, 255, 255, 0.08);
            padding: 40px 50px;
            border-radius: 20px;
            text-align: center;
            backdrop-filter: blur(12px);
            box-shadow: 0 0 20px rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        h2 {
            font-size: 2em;
            margin-bottom: 15px;
            text-shadow: 0 0 10px #a855f7, 0 0 20px #60a5fa;
        }

        p {
            font-size: 1.2em;
            margin: 8px 0;
        }

        b {
            color: #a5b4fc;
        }

        .button {
            display: inline-block;
            margin-top: 25px;
            background: linear-gradient(135deg, #7e22ce, #22d3ee);
            color: #fff;
            padding: 10px 25px;
            border-radius: 10px;
            text-decoration: none;
            transition: 0.3s;
            box-shadow: 0 0 10px #7e22ce, 0 0 20px #22d3ee;
        }

        .button:hover {
            background: linear-gradient(135deg, #22d3ee, #7e22ce);
            box-shadow: 0 0 20px #22d3ee, 0 0 40px #7e22ce;
        }
    </style>
</head>
<body>

           <div class="card">
        <h2>🎫 Selamat Datang di Sistem Tiket Wisata</h2>
        <p>Silakan pilih destinasi wisata untuk melihat harga tiket:</p>

        <a href="/ticket-beli/Papuma/20000" class="button">
            🎟 Tiket Papuma (Rp 20.000)
        </a>

        <a href="/ticket-beli/Watu-Ulo/15000" class="button">
            🎟 Tiket Watu Ulo (Rp 15.000)
        </a>

        <a href="/ticket-beli/Pancer-Puger/10000" class="button">
            🎟 Tiket Pancer Puger (Rp 10.000)
        </a>

        <br>
        <small>© 2025 Sistem Tiket Wisata - Laravel Route Demo</small>
    </div>
    <canvas id="stars"></canvas>



    <script>
        const canvas = document.getElementById('stars');
        const ctx = canvas.getContext('2d');
        let stars = [];

        function resizeCanvas() {
            canvas.width = window.innerWidth;
            canvas.height = window.innerHeight;
            stars = [];
            for (let i = 0; i < 200; i++) {
                stars.push({
                    x: Math.random() * canvas.width,
                    y: Math.random() * canvas.height,
                    radius: Math.random() * 1.5,
                    alpha: Math.random(),
                    speed: Math.random() * 0.02
                });
            }
        }

        function drawStars() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            for (let s of stars) {
                ctx.beginPath();
                ctx.arc(s.x, s.y, s.radius, 0, Math.PI * 2);
                ctx.fillStyle = `rgba(255,255,255,${s.alpha})`;
                ctx.fill();
                s.alpha += s.speed;
                if (s.alpha <= 0 || s.alpha >= 1) s.speed = -s.speed;
            }
            requestAnimationFrame(drawStars);
        }

        window.addEventListener('resize', resizeCanvas);
        resizeCanvas();
        drawStars();
    </script>
</body>
</html>