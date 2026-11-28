<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Premium Web PHP</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<nav>
    <h2>Premium<span>Web</span></h2>
    <ul>
        <li><a href="#">Home</a></li>
        <li><a href="#">Service</a></li>
        <li><a href="#">About</a></li>
        <li><a href="#">Contact</a></li>
    </ul>
</nav>


<section class="hero">

<div class="content">
    <h1>
        Bangun Website
        <span>Modern</span>
        Dengan PHP
    </h1>

    <p>
        Website cepat, elegan, responsive,
        dan siap dikembangkan menjadi sistem besar.
    </p>

    <button>
        Mulai Sekarang
    </button>
</div>


<div class="card">

<?php
$date = date("d M Y");
echo "
<h3>PHP Dynamic</h3>
<p>Website aktif tanggal:</p>
<h2>$date</h2>
";
?>

</div>

</section>


<section class="services">

<h1>Layanan Kami</h1>

<div class="boxes">

<div>
<h2>⚡ Cepat</h2>
<p>Optimasi performa website.</p>
</div>

<div>
<h2>🎨 Modern</h2>
<p>Desain mengikuti tren terbaru.</p>
</div>

<div>
<h2>🔒 Aman</h2>
<p>Struktur PHP lebih aman.</p>
</div>

</div>

</section>


<footer>
© <?php echo date("Y"); ?> Premium Web
</footer>


<script src="script.js"></script>

</body>
</html>