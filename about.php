<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About - Website Sederhana</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <h1 class="logo">MyWebsite</h1>
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="about.php" class="active">About</a></li>
                <li><a href="contact.php">Contact</a></li>
            </ul>
        </div>
    </nav>

    <main class="container">
        <section class="about-section">
            <h1>Tentang Kami</h1>
            <div class="about-content">
                <div class="about-text">
                    <h2>Siapa Kami?</h2>
                    <p>Kami adalah tim yang berdedikasi untuk membuat website sederhana namun fungsional. Dengan fokus pada user experience dan desain yang clean, kami berusaha memberikan pengalaman browsing yang menyenangkan.</p>
                    
                    <h2>Misi Kami</h2>
                    <p>Misi kami adalah membuat teknologi web yang accessible untuk semua orang. Kami percaya bahwa website yang baik tidak harus rumit, namun harus efektif dalam menyampaikan pesan.</p>
                    
                    <h2>Nilai-Nilai Kami</h2>
                    <?php
                    $values = [
                        'Kesederhanaan dalam desain',
                        'Fokus pada pengguna',
                        'Kualitas yang konsisten',
                        'Inovasi berkelanjutan'
                    ];
                    ?>
                    <ul class="values-list">
                        <?php foreach ($values as $value): ?>
                            <li>✓ <?php echo $value; ?></li>
                        <?php endforeach; ?>
                    </ul>

                    <?php
                    // Statistik sederhana
                    $stats = [
                        'Tahun Berdiri' => '2024',
                        'Tim Profesional' => '10+',
                        'Project Selesai' => '50+',
                        'Klien Puas' => '100%'
                    ];
                    ?>
                    
                    <h2>Statistik Kami</h2>
                    <div class="stats-grid">
                        <?php foreach ($stats as $label => $value): ?>
                            <div class="stat-item">
                                <h3><?php echo $value; ?></h3>
                                <p><?php echo $label; ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <p>&copy; <?php echo date('Y'); ?> MyWebsite. All rights reserved.</p>
    </footer>
</body>
</html>
