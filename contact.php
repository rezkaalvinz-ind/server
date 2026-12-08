<?php
// Proses form submission
$message_sent = false;
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = htmlspecialchars($_POST['name'] ?? '');
    $email = htmlspecialchars($_POST['email'] ?? '');
    $subject = htmlspecialchars($_POST['subject'] ?? '');
    $message = htmlspecialchars($_POST['message'] ?? '');
    
    // Validasi sederhana
    if (!empty($name) && !empty($email) && !empty($subject) && !empty($message)) {
        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            // Di sini Anda bisa menambahkan kode untuk mengirim email atau menyimpan ke database
            $message_sent = true;
        } else {
            $error_message = 'Email tidak valid!';
        }
    } else {
        $error_message = 'Semua field harus diisi!';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact - Website Sederhana</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <h1 class="logo">MyWebsite</h1>
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="contact.php" class="active">Contact</a></li>
            </ul>
        </div>
    </nav>

    <main class="container">
        <section class="contact-section">
            <h1>Hubungi Kami</h1>
            <p class="contact-intro">Ada pertanyaan? Kami siap membantu Anda!</p>
            
            <?php if ($message_sent): ?>
                <div class="success-message">
                    <p>✓ Terima kasih! Pesan Anda telah berhasil dikirim.</p>
                </div>
            <?php endif; ?>
            
            <?php if ($error_message): ?>
                <div class="error-message">
                    <p>✗ <?php echo $error_message; ?></p>
                </div>
            <?php endif; ?>
            
            <div class="contact-container">
                <form class="contact-form" method="POST" action="contact.php">
                    <div class="form-group">
                        <label for="name">Nama</label>
                        <input type="text" id="name" name="name" required placeholder="Masukkan nama Anda">
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" required placeholder="nama@email.com">
                    </div>
                    
                    <div class="form-group">
                        <label for="subject">Subjek</label>
                        <input type="text" id="subject" name="subject" required placeholder="Subjek pesan">
                    </div>
                    
                    <div class="form-group">
                        <label for="message">Pesan</label>
                        <textarea id="message" name="message" rows="5" required placeholder="Tulis pesan Anda di sini..."></textarea>
                    </div>
                    
                    <button type="submit" class="btn">Kirim Pesan</button>
                </form>
                
                <div class="contact-info">
                    <h3>Informasi Kontak</h3>
                    <?php
                    $contact_info = [
                        '📧 Email' => 'info@mywebsite.com',
                        '📱 Telepon' => '+62 123 4567 890',
                        '📍 Alamat' => 'Jl. Contoh No. 123<br>Jakarta, Indonesia',
                        '🕐 Jam Kerja' => 'Senin - Jumat: 09:00 - 17:00'
                    ];
                    
                    foreach ($contact_info as $icon => $info):
                    ?>
                        <div class="info-item">
                            <strong><?php echo $icon; ?>:</strong>
                            <p><?php echo $info; ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <p>&copy; <?php echo date('Y'); ?> MyWebsite. All rights reserved.</p>
    </footer>
</body>
</html>
