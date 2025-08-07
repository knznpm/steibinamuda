<?php
$title = 'Manajemen Fasilitas';
$current_page = 'facilities';
$edit_modal = false; // Inisialisasi variabel edit_modal
session_start();
require_once '../config/database.php';

// Check if user is logged in and is admin
if(!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

$message = '';
$error = '';

// Handle form submissions
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    if(isset($_POST['action'])) {
        try {
            switch($_POST['action']) {
                case 'add':
                    $name = $_POST['name'] ?? '';
                    $description = $_POST['description'] ?? '';
                    $category = $_POST['category'] ?? '';
                    $image = '';
                    
                    // Handle image upload
                    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
                        $filename = $_FILES['image']['name'];
                        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
                        
                        if(in_array($ext, $allowed)) {
                            $new_filename = uniqid() . '.' . $ext;
                            $upload_dir = '../assets/images/facilities/';
                            
                            // Create directory if it doesn't exist
                            if (!file_exists($upload_dir)) {
                                mkdir($upload_dir, 0777, true);
                            }
                            
                            $upload_path = $upload_dir . $new_filename;
                            
                            if(move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                                $image = $new_filename;
                            }
                        }
                    }
                    
                    $stmt = $pdo->prepare("INSERT INTO facilities (name, description, image, category) VALUES (?, ?, ?, ?)");
                    $stmt->execute([$name, $description, $image, $category]);
                    header('Location: facilities.php?success=1');
                    exit;
                    break;

                case 'edit':
                    $id = $_POST['id'] ?? '';
                    $name = $_POST['name'] ?? '';
                    $description = $_POST['description'] ?? '';
                    $category = $_POST['category'] ?? '';
                    $old_image = $_POST['old_image'] ?? '';
                    $image = '';
                    
                    // Handle image upload
                    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
                        $filename = $_FILES['image']['name'];
                        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
                        
                        if(in_array($ext, $allowed)) {
                            $new_filename = uniqid() . '.' . $ext;
                            $upload_dir = '../assets/images/facilities/';
                            
                            // Create directory if it doesn't exist
                            if (!file_exists($upload_dir)) {
                                mkdir($upload_dir, 0777, true);
                            }
                            
                            $upload_path = $upload_dir . $new_filename;
                            
                            if(move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                                $image = $new_filename;
                                
                                // Delete old image if exists
                                if($old_image && file_exists($upload_dir . $old_image)) {
                                    unlink($upload_dir . $old_image);
                                }
                            }
                        }
                    }
                    
                    if(empty($image)) {
                        $image = $old_image;
                    }
                    
                    $stmt = $pdo->prepare("UPDATE facilities SET name = ?, description = ?, image = ?, category = ? WHERE id = ?");
                    $stmt->execute([$name, $description, $image, $category, $id]);
                    header('Location: facilities.php?success=1');
                    exit;
                    break;

                case 'delete':
                    $id = $_POST['id'] ?? 0;
                    
                    if(!$id) {
                        throw new Exception('ID fasilitas tidak valid');
                    }
                    
                    // Get image filename before deleting
                    $stmt = $pdo->prepare("SELECT image FROM facilities WHERE id = ?");
                    $stmt->execute([$id]);
                    $facility = $stmt->fetch();
                    
                    if(!$facility) {
                        throw new Exception('Fasilitas tidak ditemukan');
                    }
                    
                    if($facility['image']) {
                        $image_path = '../assets/images/facilities/' . $facility['image'];
                        if(file_exists($image_path)) {
                            unlink($image_path);
                        }
                    }
                    
                    $stmt = $pdo->prepare("DELETE FROM facilities WHERE id = ?");
                    $stmt->execute([$id]);
                    
                    if($stmt->rowCount() === 0) {
                        throw new Exception('Gagal menghapus fasilitas');
                    }
                    
                    header('Location: facilities.php?success=1');
                    exit;
                    break;
            }
        } catch(PDOException $e) {
            error_log("Facilities management error: " . $e->getMessage());
            $error = "Terjadi kesalahan saat mengelola fasilitas";
        }
    }
}

// Get all facilities
try {
    $stmt = $pdo->query("SELECT * FROM facilities ORDER BY created_at DESC");
    $facilities = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    error_log("Facilities list error: " . $e->getMessage());
    $error = "Terjadi kesalahan saat mengambil daftar fasilitas";
}

require_once 'includes/header.php';
?>

                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h5 class="card-title mb-0"><?php echo $title; ?></h5>
                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addFacilityModal">
                                <i class="fas fa-plus me-2"></i>Tambah Fasilitas
                            </button>
                        </div>

                        <?php if($error): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?php echo $error; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                        <?php endif; ?>

                        <?php if(isset($_GET['success']) && $_GET['success'] == 1): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            Berhasil <?php echo $edit_modal ? 'mengupdate' : 'menambah'; ?> fasilitas!
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                        <?php endif; ?>

                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama</th>
                                        <th>Kategori</th>
                                        <th>Deskripsi</th>
                                        <th>Gambar</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($facilities as $index => $facility): ?>
                                    <tr>
                                        <td><?php echo $index + 1; ?></td>
                                        <td><?php echo htmlspecialchars($facility['name']); ?></td>
                                        <td><?php echo htmlspecialchars($facility['category']); ?></td>
                                        <td><?php echo htmlspecialchars(substr($facility['description'], 0, 100)) . (strlen($facility['description']) > 100 ? '...' : ''); ?></td>
                                        <td>
                                            <?php if($facility['image']): ?>
                                            <img src="../assets/images/facilities/<?php echo htmlspecialchars($facility['image']); ?>" 
                                                 alt="<?php echo htmlspecialchars($facility['name']); ?>" 
                                                 class="img-thumbnail" style="max-width: 100px;">
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="btn-group">
                                                <button class="btn btn-sm btn-primary" 
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#editFacilityModal" 
                                                        data-id="<?php echo $facility['id']; ?>"
                                                        data-name="<?php echo htmlspecialchars($facility['name']); ?>"
                                                        data-description="<?php echo htmlspecialchars($facility['description']); ?>"
                                                        data-category="<?php echo htmlspecialchars($facility['category']); ?>"
                                                        data-image="<?php echo htmlspecialchars($facility['image']); ?>">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button class="btn btn-sm btn-danger" 
                                                        onclick="deleteFacility(<?php echo $facility['id']; ?>)" 
                                                        data-bs-toggle="tooltip" 
                                                        data-bs-placement="top" 
                                                        title="Hapus Fasilitas">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Add Facility Modal -->
                <div class="modal fade" id="addFacilityModal" tabindex="-1">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title"><i class="fas fa-plus me-2"></i>Tambah Fasilitas</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <form method="POST" enctype="multipart/form-data">
                                <input type="hidden" name="action" value="add">
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label for="name" class="form-label">Nama Fasilitas</label>
                                        <input type="text" class="form-control" id="name" name="name" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="category" class="form-label">Kategori</label>
                                        <select class="form-select" id="category" name="category" required>
                                            <option value="">Pilih Kategori</option>
                                            <option value="Kelas">Kelas</option>
                                            <option value="Laboratorium">Laboratorium</option>
                                            <option value="Perpustakaan">Perpustakaan</option>
                                            <option value="Fasilitas Umum">Fasilitas Umum</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label for="description" class="form-label">Deskripsi</label>
                                        <textarea class="form-control" id="description" name="description" rows="3" required></textarea>
                                    </div>
                                    <div class="mb-3">
                                        <label for="image" class="form-label">Gambar Fasilitas</label>
                                        <input type="file" class="form-control" id="image" name="image" accept="image/*">
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn btn-primary">Tambah Fasilitas</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Edit Facility Modal -->
                <div class="modal fade" id="editFacilityModal" tabindex="-1">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title"><i class="fas fa-edit me-2"></i>Edit Fasilitas</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <form method="POST" enctype="multipart/form-data">
                                <input type="hidden" name="action" value="edit">
                                <input type="hidden" name="id" id="editId">
                                <input type="hidden" name="old_image" id="editOldImage">
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label for="editName" class="form-label">Nama Fasilitas</label>
                                        <input type="text" class="form-control" id="editName" name="name" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="editCategory" class="form-label">Kategori</label>
                                        <select class="form-select" id="editCategory" name="category" required>
                                            <option value="">Pilih Kategori</option>
                                            <option value="Kelas">Kelas</option>
                                            <option value="Laboratorium">Laboratorium</option>
                                            <option value="Perpustakaan">Perpustakaan</option>
                                            <option value="Fasilitas Umum">Fasilitas Umum</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label for="editDescription" class="form-label">Deskripsi</label>
                                        <textarea class="form-control" id="editDescription" name="description" rows="3" required></textarea>
                                    </div>
                                    <div class="mb-3">
                                        <label for="editImage" class="form-label">Gambar Fasilitas</label>
                                        <input type="file" class="form-control" id="editImage" name="image" accept="image/*">
                                        <div id="editImagePreview"></div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

<?php require_once 'includes/footer.php'; ?>

    <script>
        // Handle edit modal
        document.querySelectorAll('[data-bs-target="#editFacilityModal"]').forEach(button => {
            button.addEventListener('click', function() {
                const id = this.getAttribute('data-id');
                const name = this.getAttribute('data-name');
                const description = this.getAttribute('data-description');
                const category = this.getAttribute('data-category');
                const image = this.getAttribute('data-image');

                document.getElementById('editId').value = id;
                document.getElementById('editName').value = name;
                document.getElementById('editDescription').value = description;
                document.getElementById('editCategory').value = category;
                document.getElementById('editOldImage').value = image;
                
                if(image) {
                    document.getElementById('editImagePreview').innerHTML = `
                        <img src="../assets/images/facilities/${image}" 
                             alt="${name}" 
                             class="img-thumbnail" 
                             style="max-width: 200px;">
                    `;
                } else {
                    document.getElementById('editImagePreview').innerHTML = '';
                }
            });
        });

        // Handle delete facility
        function deleteFacility(id) {
            if(confirm('Apakah Anda yakin ingin menghapus fasilitas ini?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = 'facilities.php';
                
                const actionInput = document.createElement('input');
                actionInput.type = 'hidden';
                actionInput.name = 'action';
                actionInput.value = 'delete';
                
                const idInput = document.createElement('input');
                idInput.type = 'hidden';
                idInput.name = 'id';
                idInput.value = id;
                
                form.appendChild(actionInput);
                form.appendChild(idInput);
                document.body.appendChild(form);
                form.submit();
            }
        }
    </script>
</body>
</html>