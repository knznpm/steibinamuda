<?php
require_once '../config/database.php';
session_start();

// Check if user is logged in and is admin
if(!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$title = 'Edit Data Dosen';
$current_page = 'lecturers';
$message = '';
$error = '';

// Check if ID is provided
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: lecturers.php");
    exit();
}

$id = (int)$_GET['id'];

// Fetch lecturer data
$stmt = $pdo->prepare("SELECT * FROM lecturers WHERE id = ?");
$stmt->execute([$id]);
$lecturer = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$lecturer) {
    header("Location: lecturers.php");
    exit();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $name = $_POST['name'] ?? '';
        $position = $_POST['position'] ?? '';
        $education = $_POST['education'] ?? '';
        $email = $_POST['email'] ?? '';
        $linkedin = $_POST['linkedin'] ?? '';
        $photo = $lecturer['photo'] ?? '';
        
        // Handle photo upload
        if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
            $allowed = ['jpg', 'jpeg', 'png', 'gif'];
            $filename = $_FILES['photo']['name'];
            $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
            
            if (in_array($ext, $allowed)) {
                $new_filename = uniqid() . '.' . $ext;
                $upload_dir = '../assets/images/lecturers/';
                
                // Create directory if it doesn't exist
                if (!file_exists($upload_dir)) {
                    mkdir($upload_dir, 0777, true);
                }
                
                $upload_path = $upload_dir . $new_filename;
                
                if (move_uploaded_file($_FILES['photo']['tmp_name'], $upload_path)) {
                    // Delete old photo if exists
                    if ($photo && file_exists($upload_dir . $photo)) {
                        unlink($upload_dir . $photo);
                    }
                    $photo = $new_filename;
                }
            }
        }
        
        // Update lecturer data
        $stmt = $pdo->prepare("UPDATE lecturers SET name = ?, position = ?, education = ?, email = ?, linkedin = ?, photo = ? WHERE id = ?");
        $stmt->execute([$name, $position, $education, $email, $linkedin, $photo, $id]);
        
        $message = "Data dosen berhasil diperbarui";
        
        // Refresh lecturer data
        $stmt = $pdo->prepare("SELECT * FROM lecturers WHERE id = ?");
        $stmt->execute([$id]);
        $lecturer = $stmt->fetch(PDO::FETCH_ASSOC);
        
    } catch (PDOException $e) {
        error_log("Error updating lecturer: " . $e->getMessage());
        $error = "Terjadi kesalahan saat memperbarui data dosen";
    }
}

require_once 'includes/header.php';
?>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2"><?php echo $title; ?></h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <a href="lecturers.php" class="btn btn-sm btn-outline-secondary">
                        <i class="fas fa-arrow-left me-1"></i> Kembali
                    </a>
                </div>
            </div>

            <?php if ($message): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?php echo htmlspecialchars($message); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?php echo htmlspecialchars($error); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <div class="card shadow-sm">
                <div class="card-body">
                    <form method="POST" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <div class="text-center mb-3">
                                    <?php if (!empty($lecturer['photo'])): ?>
                                        <img src="../assets/images/lecturers/<?php echo htmlspecialchars($lecturer['photo']); ?>" 
                                             class="img-thumbnail mb-2" style="width: 200px; height: 200px; object-fit: cover;">
                                    <?php else: ?>
                                        <div class="bg-secondary text-white d-flex align-items-center justify-content-center mb-2" 
                                             style="width: 200px; height: 200px; margin: 0 auto;">
                                            <i class="fas fa-user fa-5x"></i>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="mb-3">
                                    <label for="photo" class="form-label">Ganti Foto Profil</label>
                                    <input type="file" class="form-control" id="photo" name="photo" accept="image/*">
                                    <div class="form-text">Biarkan kosong jika tidak ingin mengubah foto.</div>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="name" name="name" 
                                           value="<?php echo htmlspecialchars($lecturer['name']); ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label for="position" class="form-label">Jabatan <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="position" name="position" 
                                           value="<?php echo htmlspecialchars($lecturer['position']); ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label for="education" class="form-label">Pendidikan <span class="text-danger">*</span></label>
                                    <textarea class="form-control" id="education" name="education" rows="3" required><?php 
                                        echo htmlspecialchars($lecturer['education']); 
                                    ?></textarea>
                                </div>
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="email" name="email" 
                                           value="<?php echo htmlspecialchars($lecturer['email'] ?? ''); ?>">
                                </div>
                                <div class="mb-3">
                                    <label for="linkedin" class="form-label">Profil LinkedIn</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fab fa-linkedin"></i></span>
                                        <input type="url" class="form-control" id="linkedin" name="linkedin" 
                                               placeholder="https://linkedin.com/in/username"
                                               value="<?php echo htmlspecialchars($lecturer['linkedin'] ?? ''); ?>">
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="is_active" name="is_active" 
                                               value="1" <?php echo ($lecturer['is_active'] ?? 0) ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="is_active">Aktif</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex justify-content-end gap-2">
                            <a href="lecturers.php" class="btn btn-secondary">
                                <i class="fas fa-times me-1"></i> Batal
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>

<script>
// Function to preview image before upload
function previewImage(input, previewId) {
    const preview = document.getElementById(previewId);
    const file = input.files[0];
    const reader = new FileReader();

    reader.onload = function(e) {
        preview.src = e.target.result;
        preview.style.display = 'block';
    }

    if (file) {
        reader.readAsDataURL(file);
    } else {
        preview.src = '';
        preview.style.display = 'none';
    }
}

// Initialize image preview for the photo input
document.getElementById('photo').addEventListener('change', function() {
    previewImage(this, 'photo-preview');
});
</script>
