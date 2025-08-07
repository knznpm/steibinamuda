<?php
session_start();
require_once 'config/database.php';

// Initialize variables
$message = '';
$error = '';

// Check for success/error messages from other actions
if (isset($_SESSION['message'])) {
    $message = $_SESSION['message'];
    unset($_SESSION['message']);
}
if (isset($_SESSION['error'])) {
    $error = $_SESSION['error'];
    unset($_SESSION['error']);
}

try {
    // Fetch all lecturers
    $stmt = $pdo->query("SELECT * FROM lecturers ORDER BY name");
    $lecturers = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error = "Gagal memuat data dosen. Silakan coba lagi nanti.";
    error_log("Error fetching lecturers: " . $e->getMessage());
    $lecturers = [];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dosen - STEI Bina Muda</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .page-header {
            padding: 40px 0 30px;
            background: linear-gradient(135deg, #2c3e50, #3498db);
            color: white;
            margin-top: 0;
            text-align: left;
        }
        
        .page-header h1 {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.75rem;
            color: white;
            text-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .page-header p {
            font-size: 1rem;
            color: rgba(255,255,255,0.9);
            margin-bottom: 0;
            max-width: 100%;
            margin-left: 0;
            margin-right: 0;
        }
        
        /* Responsive adjustments */
        @media (min-width: 768px) {
            .page-header {
                padding: 80px 0 60px;
            }
            .page-header h1 {
                font-size: 2.8rem;
                margin-bottom: 1rem;
            }
            .page-header p {
                font-size: 1.25rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <img src="LOGO-STEI.PNG" alt="STEI Bina Muda" height="40">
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
                        <a class="nav-link" href="berita.php">Berita</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="dosen.php">Dosen</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="ukm.php">UKM</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="kontak.php">Kontak</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="ppdb.php">PPDB</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <h1>Dosen Pengajar</h1>
            <p>Tim pengajar profesional dan berpengalaman di bidangnya</p>
        </div>
    </section>
    <h2 class="text-center mb-5"><i class="fas fa-chalkboard-teacher text-primary me-2"></i>Dosen Pengajar</h2>
    <!-- Messages Section -->
    <div class="container mt-4">
        <?php if($message): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php echo htmlspecialchars($message); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php endif; ?>

        <?php if($error): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?php echo htmlspecialchars($error); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php endif; ?>
        
        <!-- Lecturers Grid -->
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4 mb-5">
            <?php if (!empty($lecturers)): ?>
                <?php foreach ($lecturers as $lecturer): ?>
                    <?php if (isset($lecturer['is_active']) && $lecturer['is_active'] == 1): ?>
                        <div class="col">
                            <div class="card h-100 shadow-sm">
                                <?php if (!empty($lecturer['photo'])): ?>
                                    <img src="assets/images/lecturers/<?php echo htmlspecialchars($lecturer['photo']); ?>" 
                                         class="card-img-top" 
                                         alt="<?php echo htmlspecialchars($lecturer['name']); ?>"
                                         style="height: 250px; object-fit: cover;">
                                <?php else: ?>
                                    <div class="text-center py-5 bg-light">
                                        <i class="fas fa-user-graduate fa-5x text-muted"></i>
                                    </div>
                                <?php endif; ?>
                                
                                <div class="card-body text-center">
                                    <h5 class="card-title mb-1"><?php echo htmlspecialchars($lecturer['name']); ?></h5>
                                    <?php if (!empty($lecturer['position'])): ?>
                                        <p class="text-muted mb-2"><?php echo htmlspecialchars($lecturer['position']); ?></p>
                                    <?php endif; ?>
                                    
                                    <?php if (!empty($lecturer['education'])): ?>
                                        <p class="card-text small text-muted">
                                            <i class="fas fa-graduation-cap me-1"></i>
                                            <?php echo htmlspecialchars($lecturer['education']); ?>
                                        </p>
                                    <?php endif; ?>
                                    
                                    <div class="mt-3">
                                        <?php if (!empty($lecturer['email'])): ?>
                                            <a href="mailto:<?php echo htmlspecialchars($lecturer['email']); ?>" 
                                               class="btn btn-sm btn-outline-primary me-1"
                                               title="Email">
                                                <i class="fas fa-envelope"></i>
                                            </a>
                                        <?php endif; ?>
                                        
                                        <?php if (!empty($lecturer['linkedin'])): ?>
                                            <a href="<?php echo htmlspecialchars($lecturer['linkedin']); ?>" 
                                               class="btn btn-sm btn-outline-primary me-1"
                                               target="_blank"
                                               title="LinkedIn">
                                                <i class="fab fa-linkedin-in"></i>
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center py-5">
                    <i class="fas fa-user-graduate fa-4x text-muted mb-3"></i>
                    <p class="lead text-muted">Belum ada data dosen yang tersedia.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>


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