<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cafe Senja</title>

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial, sans-serif;
        }

        body{
            transition:0.3s;
            background:#f5f5f5;
            color:#333;
        }

        body.dark{
            background:#1e1e1e;
            color:white;
        }

        nav{
            display:flex;
            justify-content:space-between;
            align-items:center;
            padding:20px 50px;
            background:#6f4e37;
            color:white;
        }

        nav ul{
            display:flex;
            list-style:none;
            gap:20px;
        }

        nav a{
            text-decoration:none;
            color:white;
        }

        .btn{
            padding:10px 15px;
            border:none;
            cursor:pointer;
            border-radius:5px;
        }

        .hero{
            height:80vh;
            display:flex;
            flex-direction:column;
            justify-content:center;
            align-items:center;
            text-align:center;
            padding:20px;
        }

        .hero h1{
            font-size:50px;
            margin-bottom:20px;
        }

        .hero p{
            max-width:600px;
            margin-bottom:20px;
        }

        .menu{
            padding:50px;
            text-align:center;
        }

        .menu-items{
            display:flex;
            justify-content:center;
            gap:20px;
            flex-wrap:wrap;
            margin-top:30px;
        }

        .card{
            width:250px;
            padding:20px;
            border-radius:10px;
            background:white;
            box-shadow:0 2px 10px rgba(0,0,0,.1);
        }

        body.dark .card{
            background:#2d2d2d;
        }

        footer{
            text-align:center;
            padding:20px;
            background:#6f4e37;
            color:white;
        }
    </style>
</head>
<body>

<nav>
    <h2>☕ Cafe Senja</h2>

    <ul>
        <li><a href="#home">Home</a></li>
        <li><a href="#menu">Menu</a></li>
    </ul>

    <button id="themeToggle" class="btn">
        🌙 Dark Mode
    </button>
</nav>

<section class="hero" id="home">
    <h1>Selamat Datang di Cafe Senja</h1>

    <p>
        Tempat terbaik untuk menikmati kopi,
        bersantai, dan menghabiskan waktu bersama teman.
    </p>

    <button class="btn">
        Pesan Sekarang
    </button>
</section>

<section class="menu" id="menu">

    <h2>Menu Favorit</h2>

    <div class="menu-items">

        <div class="card">
            <h3>Espresso</h3>
            <p>Rp 15.000</p>
        </div>

        <div class="card">
            <h3>Cappuccino</h3>
            <p>Rp 25.000</p>
        </div>

        <div class="card">
            <h3>Latte</h3>
            <p>Rp 28.000</p>
        </div>

    </div>

</section>

<footer>
    <p>© 2026 Cafe Senja</p>
</footer>

<script>

    const toggleBtn = document.getElementById('themeToggle');

    if(localStorage.getItem('theme') === 'dark'){
        document.body.classList.add('dark');
    }

    toggleBtn.addEventListener('click', () => {

        document.body.classList.toggle('dark');

        if(document.body.classList.contains('dark')){
            localStorage.setItem('theme','dark');
        }else{
            localStorage.setItem('theme','light');
        }

    });

</script>

</body>
</html>