<?php
require_once 'config/database.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>STEI Bina Muda Bandung</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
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
                        <a class="nav-link active" href="index.php">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="fasilitas.php">Fasilitas</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="berita.php">Berita</a>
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

    <!-- Hero Section -->
    <section class="hero-section mt-4 pt-4">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center">
                    <h1 class="display-4 fw-bold mb-4">Selamat Datang di STEI Bina Muda</h1>
                    <p class="lead mb-4">Muda Beda Berkarya</p>
                    <a href="ppdb.php" class="btn btn-primary btn-lg">Daftar Sekarang</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Keunggulan Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-5">Keunggulan Kami</h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center">
                            <i class="fas fa-graduation-cap fa-3x text-primary mb-3"></i>
                            <h5 class="card-title">Akreditasi Sangat Baik</h5>
                            <p class="card-text">Program studi terakreditasi BAN-PT dengan fasilitas modern dan kurikulum terbaru.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center">
                            <i class="fas fa-chalkboard-teacher fa-3x text-primary mb-3"></i>
                            <h5 class="card-title">Dosen Berkualitas</h5>
                            <p class="card-text">Dosen berpengalaman dengan latar belakang akademik dan profesional yang mumpuni.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center">
                            <i class="fas fa-briefcase fa-3x text-primary mb-3"></i>
                            <h5 class="card-title">Peluang Karir</h5>
                            <p class="card-text">Kerjasama dengan berbagai perusahaan untuk memastikan masa depan karir yang cerah.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Program Studi Section -->
    <section class="py-5">
        <div class="container">
            <h2 class="text-center mb-5">Program Studi</h2>
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title"><i class="fas fa-landmark text-primary me-2"></i>Ekonomi Syariah</h5>
                            <p class="card-text">Program studi yang mempelajari prinsip-prinsip ekonomi Islam, manajemen keuangan syariah, dan pengembangan bisnis berbasis syariah.</p>
                            <ul class="list-unstyled">
                                <li><i class="fas fa-check text-primary me-2"></i>Akreditasi Sangat Baik</li>
                                <li><i class="fas fa-check text-primary me-2"></i>Durasi 4 Tahun</li>
                                <li><i class="fas fa-check text-primary me-2"></i>Gelar S.E</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title"><i class="fas fa-university text-primary me-2"></i>Perbankan Syariah</h5>
                            <p class="card-text">Program studi yang mempelajari operasional perbankan syariah, manajemen risiko syariah, dan pengembangan produk perbankan syariah.</p>
                            <ul class="list-unstyled">
                                <li><i class="fas fa-check text-primary me-2"></i>Akreditasi Sangat Baik</li>
                                <li><i class="fas fa-check text-primary me-2"></i>Durasi 4 Tahun</li>
                                <li><i class="fas fa-check text-primary me-2"></i>Gelar S.E</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Fasilitas Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-5">Fasilitas Kampus</h2>
            <div class="row g-4">
                <?php
                // Fetch 3 random facilities to display on the homepage
                $stmt = $pdo->query("SELECT * FROM facilities ORDER BY RAND() LIMIT 3");
                while($facility = $stmt->fetch()) {
                ?>
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <img src="assets/images/facilities/<?php echo $facility['image']; ?>" class="card-img-top" alt="<?php echo $facility['name']; ?>">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo $facility['name']; ?></h5>
                            <h6 class="card-subtitle mb-2 text-muted"><?php echo $facility['category']; ?></h6>
                            <p class="card-text"><?php echo $facility['description']; ?></p>
                        </div>
                    </div>
                </div>
                <?php } ?>
            </div>
            <div class="text-center mt-4">
                <a href="fasilitas.php" class="btn btn-primary">Lihat Semua Fasilitas</a>
            </div>
        </div>
    </section>

    <!-- Berita Terbaru Section -->
    <section class="py-5">
        <div class="container">
            <h2 class="text-center mb-5">Berita Terbaru</h2>
            <div class="row g-4">
                <?php
                $stmt = $pdo->query("SELECT * FROM news ORDER BY created_at DESC LIMIT 3");
                while($news = $stmt->fetch()) {
                ?>
                <div class="col-md-4 d-flex">
                    <div class="card w-100 border-0 shadow-sm d-flex flex-column">
                        <?php if($news['image']): ?>
                        <div class="ratio ratio-16x9">
                            <img src="assets/images/news/<?php echo $news['image']; ?>" class="card-img-top object-fit-cover" alt="<?php echo $news['title']; ?>">
                        </div>
                        <?php endif; ?>
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?php echo $news['title']; ?></h5>
                            <p class="card-text flex-grow-1"><?php echo substr(strip_tags($news['content']), 0, 100); ?>...</p>
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <small class="text-muted">
                                    <i class="far fa-calendar-alt me-1"></i>
                                    <?php echo date('d F Y', strtotime($news['created_at'])); ?>
                                </small>
                                <a href="berita-detail.php?id=<?php echo $news['id']; ?>" class="btn btn-primary">Baca Selengkapnya</a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php } ?>
            </div>
            <div class="text-center mt-4">
                <a href="berita.php" class="btn btn-primary">Lihat Semua Berita</a>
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