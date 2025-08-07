<?php
session_start();
require_once 'config/database.php';

// Ambil data terakhir yang diinput
try {
    $stmt = $pdo->query("SELECT * FROM ppdb_registrations 
        WHERE email = '{$_SESSION['user_email']}' 
        ORDER BY created_at DESC LIMIT 1");
    $registration = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("PPDB fetch error: " . $e->getMessage());
    $registration = null;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PPDB - STEI Bina Muda</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .success-container {
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            text-align: center;
        }
        .success-icon {
            font-size: 100px;
            color: #28a745;
        }
        .btn-back {
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="success-container">
        <div class="mb-4">
            <i class="fas fa-check-circle success-icon"></i>
        </div>
        <h2 class="mb-4">Pendaftaran Berhasil!</h2>
        <p class="lead mb-4">Terima kasih telah melakukan pendaftaran. Data Anda telah berhasil disimpan.</p>
        
        <?php if($registration): ?>
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="card-title">Detail Pendaftaran</h5>
                <p class="card-text">
                    <strong>Nama:</strong> <?php echo htmlspecialchars($registration['nama']); ?><br>
                    <strong>Email:</strong> <?php echo htmlspecialchars($registration['email']); ?><br>
                    <strong>Program Studi:</strong> <?php echo htmlspecialchars($registration['program_studi']); ?><br>
                    <strong>Semester:</strong> <?php echo htmlspecialchars($registration['semester']); ?><br>
                    <strong>Status:</strong> <?php echo htmlspecialchars($registration['status']); ?>
                </p>
            </div>
        </div>
        <?php endif; ?>

        <p class="mb-4">Status pendaftaran Anda akan segera diproses oleh tim kami. 
        Anda akan menerima notifikasi melalui email.</p>

        <a href="index.php" class="btn btn-primary btn-back">
            <i class="fas fa-arrow-left me-2"></i>Kembali ke Beranda
        </a>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
