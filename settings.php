<?php
// Check if session already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../config/database.php';
require_once 'auth_check.php';

$title = 'Pengaturan';
$current_page = 'settings';
$error = '';
$message = '';

// Handle form submissions
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    if(isset($_POST['action'])) {
        try {
            switch($_POST['action']) {
                case 'update_settings':
                    $site_title = $_POST['site_title'] ?? '';
                    $site_description = $_POST['site_description'] ?? '';
                    $contact_email = $_POST['contact_email'] ?? '';
                    $contact_phone = $_POST['contact_phone'] ?? '';
                    
                    // Update settings
                    $stmt = $pdo->prepare("INSERT INTO settings (key_name, value) 
                        VALUES (?, ?) 
                        ON DUPLICATE KEY UPDATE value = ?");
                    
                    $stmt->execute(['site_title', $site_title, $site_title]);
                    $stmt->execute(['site_description', $site_description, $site_description]);
                    $stmt->execute(['contact_email', $contact_email, $contact_email]);
                    $stmt->execute(['contact_phone', $contact_phone, $contact_phone]);
                    
                    $message = "Pengaturan berhasil diperbarui";
                    break;
            }
        } catch(PDOException $e) {
            error_log("Settings error: " . $e->getMessage());
            $error = "Terjadi kesalahan saat memperbarui pengaturan";
        }
    }
}

// Get current settings
try {
    $stmt = $pdo->query("SELECT * FROM settings");
    $settings = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    error_log("Settings fetch error: " . $e->getMessage());
    $settings = [];
}

require_once 'includes/header.php';
?>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0"><i class="fas fa-cog me-2"></i>Pengaturan Situs</h5>
                </div>
                <div class="card-body">
                    <?php if(!empty($error)): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?php echo htmlspecialchars($error); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    <?php endif; ?>

                    <?php if(!empty($message)): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?php echo htmlspecialchars($message); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    <?php endif; ?>

                    <form method="POST">
                        <input type="hidden" name="action" value="update_settings">
                        
                        <div class="mb-3">
                            <label for="site_title" class="form-label">Judul Situs</label>
                            <input type="text" class="form-control" id="site_title" name="site_title" 
                                value="<?php echo htmlspecialchars($settings['site_title']['value'] ?? 'STEI Bina Muda'); ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="site_description" class="form-label">Deskripsi Situs</label>
                            <textarea class="form-control" id="site_description" name="site_description" rows="3"><?php echo htmlspecialchars($settings['site_description']['value'] ?? 'Sekolah Tinggi Ekonomi dan Informatika Bina Muda'); ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="contact_email" class="form-label">Email Kontak</label>
                            <input type="email" class="form-control" id="contact_email" name="contact_email" 
                                value="<?php echo htmlspecialchars($settings['contact_email']['value'] ?? 'info@stei-binamuda.ac.id'); ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="contact_phone" class="form-label">Nomor Telepon</label>
                            <input type="tel" class="form-control" id="contact_phone" name="contact_phone" 
                                value="<?php echo htmlspecialchars($settings['contact_phone']['value'] ?? '+62 21 12345678'); ?>" required>
                        </div>

                        <button type="submit" class="btn btn-primary">Simpan Pengaturan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
