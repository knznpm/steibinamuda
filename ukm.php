<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

try {
    // Fetch all UKM data
    $stmt = $pdo->query("SELECT * FROM ukm ORDER BY nama_ukm ASC");
    $ukm_list = $stmt->fetchAll();
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UKM - STEI Bina Muda</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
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
                        <a class="nav-link" href="dosen.php">Dosen</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="ukm.php">UKM</a>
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
            <h1>Unit Kegiatan Mahasiswa</h1>
            <p>Organisasi mahasiswa yang aktif dalam pengembangan minat dan bakat</p>
        </div>
    </section>

    <!-- UKM Section -->
    <section class="py-5">
        <div class="container">
            <h2 class="text-center mb-5"><i class="fas fa-user-group text-primary me-2"></i>UKM Kampus</h2>
            <div class="row g-4">
                <?php 
                $base_url = 'http://' . $_SERVER['HTTP_HOST'] . '/BM';
                foreach ($ukm_list as $ukm): 
                    // Clean and prepare the image path
                    $foto_path = !empty($ukm['foto']) ? str_replace('../', '', $ukm['foto']) : '';
                    $image_url = !empty($foto_path) ? $base_url . '/' . ltrim($foto_path, '/') : '';
                    $image_exists = !empty($foto_path) && file_exists($foto_path);
                    
                    // Prepare description with read more
                    $max_length = 100;
                    $description = strip_tags($ukm['deskripsi']);
                    $short_description = (strlen($description) > $max_length) ? 
                        substr($description, 0, $max_length) . '...' : $description;
                ?>
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <?php if ($image_exists): ?>
                            <div class="card-img-top d-flex align-items-center justify-content-center" style="height: 200px; overflow: hidden; background-color: #f8f9fa;">
                                <img src="<?php echo $image_url; ?>" 
                                     class="img-fluid" 
                                     style="max-height: 100%; max-width: 100%; object-fit: contain;" 
                                     alt="<?php echo htmlspecialchars($ukm['nama_ukm']); ?>">
                            </div>
                        <?php else: ?>
                            <div class="bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                <i class="fas fa-image fa-3x text-muted"></i>
                            </div>
                        <?php endif; ?>
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">
                                <i class="fas fa-users text-primary me-2"></i>
                                <?php echo htmlspecialchars($ukm['nama_ukm']); ?>
                            </h5>
                            <p class="card-text flex-grow-1">
                                <?php echo nl2br(htmlspecialchars($short_description)); ?>
                            </p>
                            <div class="mt-3">
                                <small class="text-muted">
                                    <i class="far fa-calendar-alt me-1"></i>
                                    <?php echo isset($ukm['created_at']) ? date('d F Y', strtotime($ukm['created_at'])) : ''; ?>
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    </style>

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
        
        .card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            height: 100%;
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
        }
        
        .card-title {
            font-weight: 600;
            color: #212529;
        }
        
        .card-text {
            color: #6c757d;
            margin-bottom: 1rem;
        }
        
        .btn-primary {
            background-color: #0d6efd;
            border-color: #0d6efd;
        }
        
        .btn-primary:hover {
            background-color: #0b5ed7;
            border-color: #0a58ca;
        }
    </style>
</body>
</html>
