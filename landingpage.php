<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MJ EXPRESS</title>
    <style>
        /* -------------------- ROOT COLOR --------------------- */
        :root {
            --bg: #ffffff;
            --text: #222;
            --primary: #d60000;
            --nav-btn: #ff3b3b;
            --login-btn: #a30000;
            --card-bg: #f6f6f6;
            --shadow: rgba(0,0,0,0.2);
        }

        /* DARK MODE */
        [data-theme="dark"] {
            --bg: #121212;
            --text: #e6e6e6;
            --primary: #ff4444;
            --nav-btn: #b32626;
            --login-btn: #7a1111;
            --card-bg: #1e1e1e;
            --shadow: rgba(255, 255, 255, 0.1);
        }

        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background-color: var(--bg);
            color: var(--text);
            transition: 0.3s;
        }

        /* -------------------- NAVBAR --------------------- */
        .navbar {
            background-color: var(--primary);
            color: white;
            padding: 15px 35px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 10;
            box-shadow: 0 4px 8px var(--shadow);
        }

        .navbar h1 {
            margin: 0;
            font-size: 26px;
            font-weight: bold;
        }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .btn {
            color: white;
            text-decoration: none;
            font-weight: bold;
            padding: 10px 18px;
            border-radius: 7px;
            transition: 0.25s;
        }

        .menu-btn {
            background-color: var(--nav-btn);
        }

        .menu-btn:hover {
            opacity: 0.8;
        }

        .login-btn {
            background-color: var(--login-btn);
        }

        .login-btn:hover {
            opacity: 0.8;
        }

        /* Toggle Mode */
        .theme-toggle {
            background: white;
            color: black;
            padding: 8px 12px;
            border-radius: 50px;
            cursor: pointer;
            font-size: 14px;
            border: none;
            transition: 0.3s;
        }

        /* -------------------- HERO SECTION --------------------- */
        .container {
            display: flex;
            padding: 60px;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }

        .text-section {
            width: 50%;
            min-width: 300px;
            animation: fadeInLeft 1s ease;
        }

        @keyframes fadeInLeft {
            from {
                opacity: 0;
                transform: translateX(-40px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .text-section h2 {
            color: var(--primary);
            font-size: 32px;
            margin-bottom: 10px;
        }

        .text-section p {
            font-size: 18px;
            line-height: 1.6;
        }

        .image-section img {
            width: 430px;
            border-radius: 10px;
            box-shadow: 0 4px 10px var(--shadow);
            animation: fadeInRight 1s ease;
        }

        @keyframes fadeInRight {
            from {
                opacity: 0;
                transform: translateX(40px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        /* -------------------- FEATURES SECTION --------------------- */
        .features {
            text-align: center;
            padding: 40px 20px;
        }

        .features h2 {
            font-size: 30px;
            color: var(--primary);
            margin-bottom: 25px;
        }

        .feature-cards {
            display: flex;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        .card {
            background-color: var(--card-bg);
            width: 280px;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 10px var(--shadow);
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-6px);
        }

        .card h3 {
            margin-bottom: 12px;
            color: var(--primary);
        }

        .card p {
            font-size: 15px;
        }

        @media(max-width: 768px) {
            .container {
                flex-direction: column;
                text-align: center;
            }
            .text-section, .image-section {
                width: 100%;
            }
        }
    </style>
</head>

<body>

    <!-- HEADER -->
    <div class="navbar">
        <h1>MJ EXPRESS</h1>

        <div class="nav-right">
            <a href="pengiriman.php" class="btn menu-btn">Pengiriman Barang</a>
            <a href="login.php" class="btn login-btn">Login</a>

            <!-- Toggle Button -->
            <button class="theme-toggle" id="themeToggle">🌙</button>
        </div>
    </div>

    <!-- HERO SECTION -->
    <div class="container">
        <div class="text-section">
            <h2>Sejarah MJ EXPRESS</h2>
            <p>
                MJ EXPRESS berdiri sejak tahun <b>2023</b> dan kini menjadi salah satu 
                ekspedisi yang berkembang pesat di Indonesia.  
                Kami berkomitmen memberikan layanan pengiriman cepat, aman, dan terpercaya.
            </p>
        </div>

        <div class="image-section">
            <img src="foto.png" alt="Orang menerima paket">
        </div>
    </div>

    <!-- FEATURES -->
    <div class="features">
        <h2>Keunggulan MJ EXPRESS</h2>

        <div class="feature-cards">

            <div class="card">
                <h3>🚀 Pengiriman Cepat</h3>
                <p>Didukung armada yang luas dan sistem tracking real-time membuat barang Anda sampai lebih cepat.</p>
            </div>

            <div class="card">
                <h3>🛡️ Keamanan Terjamin</h3>
                <p>Setiap paket diproses dengan standar tinggi untuk memastikan keamanan barang Anda.</p>
            </div>

            <div class="card">
                <h3>📦 Layanan Jemput Paket</h3>
                <p>Kami siap menjemput paket ke rumah Anda tanpa biaya tambahan untuk area tertentu.</p>
            </div>

            <div class="card">
                <h3>💬 Customer Service 24/7</h3>
                <p>Butuh bantuan? Tim kami selalu tersedia kapan saja.</p>
            </div>

        </div>
    </div>

    <!-- JS: Toggle Dark Mode -->
    <script>
        const toggle = document.getElementById("themeToggle");
        const body = document.body;

        toggle.addEventListener("click", () => {
            const currentTheme = body.getAttribute("data-theme");
            if (currentTheme === "dark") {
                body.removeAttribute("data-theme");
                toggle.textContent = "🌙";
            } else {
                body.setAttribute("data-theme", "dark");
                toggle.textContent = "🔆";
            }
        });
    </script>

</body>
</html>
