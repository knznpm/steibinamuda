<?php
require_once 'config/database.php';

// Get contact information
$stmt = $pdo->query("SELECT * FROM contact_info LIMIT 1");
$contact = $stmt->fetch();

// WhatsApp number (with country code, remove any non-numeric characters)
$whatsapp_number = '6285135135116'; // Format: 6281234567890 (without + or spaces)
$whatsapp_url = "https://wa.me/{$whatsapp_number}";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PPDB - STEI Bina Muda</title>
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
        .whatsapp-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border: none;
            border-radius: 10px;
            overflow: hidden;
            text-align: center;
            padding: 2rem;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }
        .whatsapp-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        .whatsapp-icon {
            font-size: 4rem;
            color: #25D366;
            margin-bottom: 1.5rem;
        }
        .whatsapp-btn {
            background-color: #25D366;
            color: white;
            font-size: 1.2rem;
            font-weight: 500;
            padding: 0.75rem 2rem;
            border-radius: 50px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
            margin-top: 1.5rem;
        }
        .whatsapp-btn:hover {
            background-color: #128C7E;
            transform: translateY(-2px);
            color: white;
            box-shadow: 0 6px 20px rgba(37, 211, 102, 0.4);
        }
        .section-title {
            position: relative;
            display: inline-block;
            margin-bottom: 3rem;
        }
        .section-title:after {
            content: '';
            position: absolute;
            width: 50px;
            height: 3px;
            background: #0d6efd;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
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
                        <a class="nav-link" href="dosen.php">Dosen</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="ukm.php">UKM</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="kontak.php">Kontak</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="ppdb.php">PPDB</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <h1>Pendaftaran Online</h1>
            <p>Daftar sekarang dan mulai perjalanan pendidikan Anda bersama STEI Bina Muda</p>
        </div>
    </section>

    <!-- WhatsApp Section -->
            
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card shadow-sm">
                        <div class="card-body p-5">
                            <div class="whatsapp-card">
                                <i class="fab fa-whatsapp whatsapp-icon"></i>
                                <h3>Pendaftaran via WhatsApp</h3>
                                <p class="text-muted mb-4">Klik tombol di bawah untuk memulai pendaftaran atau konsultasi langsung dengan tim kami melalui WhatsApp</p>
                                <a href="<?php echo $whatsapp_url; ?>" class="whatsapp-btn">
                                    <i class="fab fa-whatsapp me-2"></i>
                                    Chat via WhatsApp
                                </a>
                                <p class="text-muted mt-3 mb-0">Nomor WhatsApp: +<?php echo $whatsapp_number; ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
           

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto-redirect to WhatsApp after 3 seconds
        document.addEventListener('DOMContentLoaded', function() {
            // Uncomment the line below to enable auto-redirect
            // setTimeout(() => window.location.href = '<?php echo $whatsapp_url; ?>', 3000);
        });
    </script>
    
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
   
</body>
</html>