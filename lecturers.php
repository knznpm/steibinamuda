<?php
$title = 'Manajemen Dosen';
$current_page = 'lecturers';
$edit_modal = false;
session_start();
require_once '../config/database.php';

// Check if user is logged in and is admin
if(!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$message = '';
$error = '';

// Handle form submissions
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Display any existing messages
    if(isset($_GET['message'])) {
        $message = htmlspecialchars($_GET['message']);
    }
    
    if(isset($_POST['action'])) {
        try {
            switch($_POST['action']) {
                case 'add':

                    $name = $_POST['name'] ?? '';
                    $position = $_POST['position'] ?? '';
                    $education = $_POST['education'] ?? '';
                    $email = $_POST['email'] ?? '';
                    $linkedin = $_POST['linkedin'] ?? '';
                    $photo = '';
                    
                    // Handle photo upload
                    if(isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
                        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
                        $filename = $_FILES['photo']['name'];
                        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
                        
                        if(in_array($ext, $allowed)) {
                            $new_filename = uniqid() . '.' . $ext;
                            $upload_dir = '../assets/images/lecturers/';
                            
                            // Create directory if it doesn't exist
                            if (!file_exists($upload_dir)) {
                                mkdir($upload_dir, 0777, true);
                            }
                            
                            $upload_path = $upload_dir . $new_filename;
                            
                            if(move_uploaded_file($_FILES['photo']['tmp_name'], $upload_path)) {
                                $photo = $new_filename;
                            }
                        }
                    }
                    
                    // Insert new lecturer with status 'active'
                    $stmt = $pdo->prepare("INSERT INTO lecturers (name, position, education, photo, email, linkedin, is_active) VALUES (?, ?, ?, ?, ?, ?, 1)");
                    $stmt->execute([$name, $position, $education, $photo, $email, $linkedin]);
                    $message = "Dosen berhasil ditambahkan";
                    // Redirect to prevent form resubmission
                    header("Location: lecturers.php?message=" . urlencode($message));
                    exit();
                    break;

                case 'edit':
                    $id = $_POST['id'] ?? 0;
                    $name = $_POST['name'] ?? '';
                    $position = $_POST['position'] ?? '';
                    $education = $_POST['education'] ?? '';
                    $email = $_POST['email'] ?? '';
                    $linkedin = $_POST['linkedin'] ?? '';
                    $photo = $_POST['current_photo'] ?? '';
                    
                    // Handle new photo upload
                    if(isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
                        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
                        $filename = $_FILES['photo']['name'];
                        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
                        
                        if(in_array($ext, $allowed)) {
                            $new_filename = uniqid() . '.' . $ext;
                            $upload_dir = '../assets/images/lecturers/';
                            
                            // Create directory if it doesn't exist
                            if (!file_exists($upload_dir)) {
                                mkdir($upload_dir, 0777, true);
                            }
                            
                            $upload_path = $upload_dir . $new_filename;
                            
                            if(move_uploaded_file($_FILES['photo']['tmp_name'], $upload_path)) {
                                // Delete old photo if exists
                                if($photo && file_exists('../assets/images/lecturers/' . $photo)) {
                                    unlink('../assets/images/lecturers/' . $photo);
                                }
                                $photo = $new_filename;
                            }
                        }
                    }
                    
                    $stmt = $pdo->prepare("UPDATE lecturers SET name = ?, position = ?, education = ?, photo = ?, email = ?, linkedin = ? WHERE id = ?");
                    $stmt->execute([$name, $position, $education, $photo, $email, $linkedin, $id]);
                    $message = "Dosen berhasil diperbarui";
                    break;

                case 'delete':
                    $id = $_POST['id'] ?? 0;
                    
                    // Get photo filename before deleting
                    $stmt = $pdo->prepare("SELECT photo FROM lecturers WHERE id = ?");
                    $stmt->execute([$id]);
                    $lecturer = $stmt->fetch();
                    
                    // Delete lecturer
                    $stmt = $pdo->prepare("DELETE FROM lecturers WHERE id = ?");
                    $stmt->execute([$id]);
                    
                    // Delete photo file if exists
                    if($lecturer && $lecturer['photo'] && file_exists('../assets/images/lecturers/' . $lecturer['photo'])) {
                        unlink('../assets/images/lecturers/' . $lecturer['photo']);
                    }
                    
                    $message = "Dosen berhasil dihapus";
                    break;
            }
        } catch(PDOException $e) {
            error_log("Lecturers management error: " . $e->getMessage());
            $error = "Terjadi kesalahan saat mengelola dosen";
        }
    }
}

// Get all lecturers with author information
try {
    $stmt = $pdo->query("SELECT * FROM lecturers");
    $lecturers = $stmt->fetchAll();
} catch(PDOException $e) {
    error_log("Error fetching lecturers: " . $e->getMessage());
    $error = "Terjadi kesalahan saat mengambil data dosen";
}

require_once 'includes/header.php';
?>
<script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
<!-- Bootstrap JS Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        <!-- Main Content -->
        <main class="col-md-12 ms-sm-auto col-lg-12 px-md-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2"><?php echo $title; ?></h1>
            </div>

            <?php if(!empty($message)): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?php echo $message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>
            
            <?php if(!empty($error)): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?php echo $error; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>

            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="card-title mb-0">Daftar Dosen</h5>
                        <div class="d-flex gap-2">
                            <div class="input-group input-group-sm" style="width: 250px;">
                                <span class="input-group-text bg-white"><i class="fas fa-search text-muted"></i></span>
                                <input type="text" id="searchLecturer" class="form-control" placeholder="Cari dosen...">
                            </div>
                            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addLecturerModal">
                                <i class="fas fa-plus me-1"></i> Tambah
                            </button>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th width="50">#</th>
                                    <th width="80">Foto</th>
                                    <th>Nama</th>
                                    <th>Jabatan</th>
                                    <th>Pendidikan</th>
                                    <th>Status</th>
                                    <th width="150" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($lecturers)): ?>
                                    <?php foreach ($lecturers as $index => $lecturer): ?>
                                        <tr>
                                            <td><?php echo $index + 1; ?></td>
                                            <td>
                                                <?php if (!empty($lecturer['photo']) && file_exists('../assets/images/lecturers/' . $lecturer['photo'])): ?>
                                                    <img src="../assets/images/lecturers/<?php echo htmlspecialchars($lecturer['photo']); ?>" alt="<?php echo htmlspecialchars($lecturer['name']); ?>" class="img-thumbnail" style="width: 60px; height: 60px; object-fit: cover;">
                                                <?php else: ?>
                                                    <div class="bg-secondary text-white d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                                        <i class="fas fa-user"></i>
                                                    </div>
                                                <?php endif; ?>
                                            </td>
                                            <td><?php echo htmlspecialchars($lecturer['name']); ?></td>
                                            <td><?php echo htmlspecialchars($lecturer['position']); ?></td>
                                            <td><?php echo nl2br(htmlspecialchars($lecturer['education'])); ?></td>
                                            <td>
                                                <span class="badge bg-<?php echo $lecturer['is_active'] ? 'success' : 'secondary'; ?>">
                                                    <?php echo $lecturer['is_active'] ? 'Aktif' : 'Non-aktif'; ?>
                                                </span>
                                            </td>
                                            <td class="text-center">
                                                <a href="edit_lecturer.php?id=<?php echo $lecturer['id']; ?>" class="btn btn-sm btn-info text-white">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus dosen <?php echo addslashes($lecturer['name']); ?>?');">
                                                    <input type="hidden" name="action" value="delete">
                                                    <input type="hidden" name="id" value="<?php echo $lecturer['id']; ?>">
                                                    <button type="submit" class="btn btn-sm btn-danger">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="7" class="text-center">Tidak ada data dosen</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                    </div>
                    
                    <?php if(!empty($lecturers)): ?>
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <div class="text-muted small">
                            Menampilkan <?php echo count($lecturers); ?> dari <?php echo count($lecturers); ?> dosen
                        </div>
                        <nav>
                            <ul class="pagination pagination-sm mb-0">
                                <li class="page-item disabled">
                                    <a class="page-link" href="#" tabindex="-1" aria-disabled="true">Sebelumnya</a>
                                </li>
                                <li class="page-item active"><a class="page-link" href="#">1</a></li>
                                <li class="page-item">
                                    <a class="page-link" href="#">Selanjutnya</a>
                                </li>
                            </ul>
                        </nav>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>
</div>

<!-- Add Lecturer Modal -->
<div class="modal fade" id="addLecturerModal" tabindex="-1" aria-labelledby="addLecturerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="addLecturerModalLabel">Tambah Dosen Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" enctype="multipart/form-data" id="addLecturerForm">
                <div class="modal-body">
                    <input type="hidden" name="action" value="add">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="name" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Jabatan <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="position" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Pendidikan <span class="text-danger">*</span></label>
                                <textarea class="form-control" name="education" rows="3" required></textarea>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" name="email">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">LinkedIn</label>
                                <input type="url" class="form-control" name="linkedin" placeholder="https://linkedin.com/in/username">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Foto</label>
                                <input type="file" class="form-control" name="photo" accept="image/*" id="lecturerPhoto">
                                <div class="form-text">Format: JPG, JPEG, PNG, atau GIF. Maksimal 2MB.</div>
                                <div class="mt-2" id="photoPreview"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Form Page -->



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

        // Initialize Bootstrap tooltips and popovers when document is ready
        document.addEventListener('DOMContentLoaded', function() {
            // Tooltips
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });

            // Popovers
            var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
            var popoverList = popoverTriggerList.map(function (popoverTriggerEl) {
                return new bootstrap.Popover(popoverTriggerEl);
            });

            // Initialize toast messages
            var toastElList = [].slice.call(document.querySelectorAll('.toast'));
            var toastList = toastElList.map(function(toastEl) {
                return new bootstrap.Toast(toastEl, {autohide: true, delay: 5000});
            });
            toastList.forEach(toast => toast.show());



            // Handle delete button clicks
            var deleteButtons = document.querySelectorAll('.btn-delete');
            deleteButtons.forEach(function(button) {
                button.addEventListener('click', function(e) {
                    e.preventDefault();
                    var form = this.closest('form');
                    var lecturerName = this.getAttribute('data-name');
                    
                    if (confirm('Apakah Anda yakin ingin menghapus data dosen "' + lecturerName + '"?')) {
                        form.submit();
                    }
                });
            });

            // Form validation for add lecturer form
            var addForm = document.getElementById('addLecturerForm');
            if (addForm) {
                addForm.addEventListener('submit', function(e) {
                    const requiredFields = this.querySelectorAll('[required]');
                    let isValid = true;
                    
                    requiredFields.forEach(field => {
                        if (!field.value.trim()) {
                            field.classList.add('is-invalid');
                            isValid = false;
                        } else {
                            field.classList.remove('is-invalid');
                        }
                    });
                    
                    if (!isValid) {
                        e.preventDefault();
                        alert('Harap isi semua field yang wajib diisi.');
                    }
                });
            }

            // Reset form when add modal is closed
            var addModal = document.getElementById('addLecturerModal');
            if (addModal) {
                addModal.addEventListener('hidden.bs.modal', function() {
                    var form = this.querySelector('form');
                    if (form) {
                        form.reset();
                        var previewImg = document.getElementById('preview-photo');
                        if (previewImg) {
                            previewImg.src = '../assets/images/default-avatar.png';
                        }
                    }
                    
                    // Remove validation classes
                    var invalidFields = document.querySelectorAll('.is-invalid');
                    invalidFields.forEach(field => {
                        field.classList.remove('is-invalid');
                    });
                });
            }
        });
    </script>
</body>
</html>