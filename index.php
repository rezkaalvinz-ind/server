<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - Website Sederhana</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <h1 class="logo">MyWebsite</h1>
            <ul class="nav-links">
                <li><a href="index.php" class="active">Home</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="contact.php">Contact</a></li>
            </ul>
        </div>
    </nav>

    <main class="container">
        <section class="hero">
            <h1>Selamat Datang!</h1>
            <p>Ini adalah website sederhana dengan 3 halaman PHP</p>
            <a href="about.php" class="btn">Pelajari Lebih Lanjut</a>
        </section>

        <section class="features">
            <div class="feature-card">
                <h3>🎨 Desain Modern</h3>
                <p>Tampilan yang bersih dan mudah dinavigasi</p>
            </div>
            <div class="feature-card">
                <h3>📱 Responsive</h3>
                <p>Tampil sempurna di semua perangkat</p>
            </div>
            <div class="feature-card">
                <h3>⚡ Cepat</h3>
                <p>Loading yang sangat cepat</p>
            </div>
        </section>

        <?php
        // Menampilkan waktu saat ini
        date_default_timezone_set('Asia/Jakarta');
        $current_time = date('l, d F Y - H:i:s');
        ?>
        
        <section class="info-box">
            <p><strong>Waktu Server:</strong> <?php echo $current_time; ?></p>
        </section>
    </main>

    <footer>
        <p>&copy; <?php echo date('Y'); ?> MyWebsite. All rights reserved.</p>
    </footer>
</body>
</html>
