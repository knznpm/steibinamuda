<?php
require_once 'config/database.php';

// Get news ID from URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Get news details
$stmt = $pdo->prepare("SELECT * FROM news WHERE id = ?");
$stmt->execute([$id]);
$news = $stmt->fetch();

// If news not found, redirect to news page
if(!$news) {
    header("Location: berita.php");
    exit();
}

// Get current URL
$current_url = 'http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $news['title']; ?> - STEI Bina Muda Bandung</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <img src="LOGO-STEI.png" alt="STEI Bina Muda" height="40">
                STEI Bina Muda
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="fasilitas.php">Fasilitas</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="berita.php">Berita</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="dosen.php">Dosen</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="ukm.php">UKM</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="kontak.php">Kontak</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn btn-light text-primary ms-2" href="ppdb.php">PPDB</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- News Detail Section -->
    <section class="py-5 mt-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.php">Beranda</a></li>
                            <li class="breadcrumb-item"><a href="berita.php">Berita</a></li>
                            <li class="breadcrumb-item active" aria-current="page"><?php echo $news['title']; ?></li>
                        </ol>
                    </nav>

                    <article class="news-detail-card">
                        <div class="news-header">
                            <h1 class="news-title"><?php echo $news['title']; ?></h1>
                            <div class="news-meta">
                                <span class="news-date">
                                    <i class="far fa-calendar-alt"></i>
                                    <?php echo date('d F Y', strtotime($news['created_at'])); ?>
                                </span>
                            </div>
                        </div>

                        <?php if($news['image']): ?>
                        <div class="news-featured-image">
                            <img src="assets/images/news/<?php echo $news['image']; ?>" 
                                 alt="<?php echo $news['title']; ?>" 
                                 class="img-fluid">
                        </div>
                        <?php endif; ?>

                        <div class="news-content">
                            <?php 
                            // Format konten berita
                            $content = $news['content'];
                            // Ganti line breaks dengan paragraf
                            $content = '<p>' . str_replace("\n", '</p><p>', $content) . '</p>';
                            // Tambahkan styling untuk paragraf
                            $content = str_replace('<p>', '<p class="news-paragraph">', $content);
                            echo $content;
                            ?>
                        </div>

                        <!-- Share Buttons -->
                        <div class="news-share">
                            <h5>Bagikan Berita</h5>
                            <div class="social-links">
                                <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode($current_url); ?>" target="_blank" class="btn-facebook" title="Bagikan ke Facebook">
                                    <i class="fab fa-facebook-f"></i>
                                </a>
                                <a href="https://twitter.com/intent/tweet?url=<?php echo urlencode($current_url); ?>&text=<?php echo urlencode($news['title']); ?>" target="_blank" class="btn-twitter" title="Bagikan ke Twitter">
                                    <i class="fab fa-twitter"></i>
                                </a>
                                <a href="https://wa.me/?text=<?php echo urlencode($news['title'] . ' ' . $current_url); ?>" target="_blank" class="btn-whatsapp" title="Bagikan ke WhatsApp">
                                    <i class="fab fa-whatsapp"></i>
                                </a>
                                <a href="https://t.me/share/url?url=<?php echo urlencode($current_url); ?>&text=<?php echo urlencode($news['title']); ?>" target="_blank" class="btn-telegram" title="Bagikan ke Telegram">
                                    <i class="fab fa-telegram"></i>
                                </a>
                            </div>
                        </div>
                    </article>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h5>STEI Bina Muda Bandung</h5>
                    <p>Muda Beda Berkarya</p>
                </div>
                <div class="col-md-4">
                    <h5>Kontak</h5>
                    <?php
                    $stmt = $pdo->query("SELECT * FROM contact_info LIMIT 1");
                    $contact = $stmt->fetch();
                    ?>
                    <p>
                        <i class="fas fa-map-marker-alt"></i> <?php echo $contact['address']; ?><br>
                        <i class="fas fa-phone"></i> <?php echo $contact['phone']; ?><br>
                        <i class="fas fa-globe"></i> <?php echo $contact['email']; ?>
                    </p>
                </div>
                <div class="col-md-4">
                    <h5>Ikuti Kami</h5>
                    <div class="social-links">
                        <a href="<?php echo $contact['facebook']; ?>" class="text-white me-2"><i class="fab fa-facebook-f"></i></a>
                        <a href="https://www.instagram.com/stei_binamudabandung?utm_source=ig_web_button_share_sheet&igsh=ZDNlZDc0MzIxNw==" class="text-white me-2" target="_blank"><i class="fab fa-instagram"></i></a>
                        <a href="https://wa.me/<?php echo $contact['whatsapp']; ?>" class="text-white"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>
            </div>
            <hr>
            <div class="text-center">
                <p>&copy; <?php echo date('Y'); ?> STEI Bina Muda Bandung. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 