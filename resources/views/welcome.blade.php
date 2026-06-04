<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cafe Senja</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<nav>
    <div class="logo">
        ☕ Cafe Senja
    </div>

    <ul>
        <li><a href="#home">Home</a></li>
        <li><a href="#menu">Menu</a></li>
        <li><a href="#about">About</a></li>
        <li><a href="#contact">Contact</a></li>
    </ul>

    <button id="themeToggle">
        🌙
    </button>
</nav>

<section id="home" class="hero">

    <div class="hero-content">
        <h1>
            Nikmati Secangkir Kebahagiaan
        </h1>

        <p>
            Cafe Senja menghadirkan kopi premium
            dengan suasana nyaman untuk bekerja,
            bersantai, dan menikmati waktu bersama.
        </p>

        <a href="#menu" class="btn">
            Lihat Menu
        </a>
    </div>

</section>

<section id="menu" class="section">

    <h2>Menu Favorit</h2>

    <div class="cards">

        <div class="card">
            <h3>Espresso</h3>
            <p>Kopi hitam pekat dengan aroma kuat.</p>
            <span>Rp 18.000</span>
        </div>

        <div class="card">
            <h3>Cappuccino</h3>
            <p>Perpaduan espresso dan susu creamy.</p>
            <span>Rp 25.000</span>
        </div>

        <div class="card">
            <h3>Latte</h3>
            <p>Minuman favorit dengan tekstur lembut.</p>
            <span>Rp 28.000</span>
        </div>

    </div>

</section>

<section id="about" class="section">

    <h2>Tentang Kami</h2>

    <p class="about-text">
        Cafe Senja berdiri dengan tujuan menghadirkan
        pengalaman menikmati kopi yang nyaman dan modern.
        Dengan biji kopi pilihan serta suasana hangat,
        kami siap menemani setiap momen Anda.
    </p>

</section>

<section id="contact" class="section">

    <h2>Kontak</h2>

    <div class="contact-box">

        <p>📍 Surabaya, Indonesia</p>
        <p>📱 +62 812-3456-7890</p>
        <p>📧 cafesenja@gmail.com</p>

    </div>

</section>

<footer>
    <p>© 2026 Cafe Senja. All Rights Reserved.</p>
</footer>

<script src="{{ asset('js/app.js') }}"></script>

</body>
</html>