<?php
$title = 'Manajemen Berita';
$current_page = 'news';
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
                    $title = $_POST['title'] ?? '';
                    $content = $_POST['content'] ?? '';
                    $image = '';
                    
                    // Handle image upload
                    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
                        $filename = $_FILES['image']['name'];
                        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
                        
                        if(in_array($ext, $allowed)) {
                            $new_filename = uniqid() . '.' . $ext;
                            $upload_dir = '../assets/images/news/';
                            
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
                    
                    $stmt = $pdo->prepare("INSERT INTO news (title, content, image, author_id) VALUES (?, ?, ?, ?)");
                    $stmt->execute([$title, $content, $image, $_SESSION['admin_id']]);
                    header('Location: news.php?success=1');
                    exit;
                    break;

                case 'edit':
                    $id = $_POST['id'] ?? 0;
                    $title = $_POST['title'] ?? '';
                    $content = $_POST['content'] ?? '';
                    $image = $_POST['current_image'] ?? '';
                    
                    // Handle new image upload
                    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
                        $filename = $_FILES['image']['name'];
                        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
                        
                        if(in_array($ext, $allowed)) {
                            $new_filename = uniqid() . '.' . $ext;
                            $upload_dir = '../assets/images/news/';
                            
                            // Create directory if it doesn't exist
                            if (!file_exists($upload_dir)) {
                                mkdir($upload_dir, 0777, true);
                            }
                            
                            $upload_path = $upload_dir . $new_filename;
                            
                            if(move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                                // Delete old image if exists
                                if($image && file_exists('../assets/images/news/' . $image)) {
                                    unlink('../assets/images/news/' . $image);
                                }
                                $image = $new_filename;
                            }
                        }
                    }
                    
                    $stmt = $pdo->prepare("UPDATE news SET title = ?, content = ?, image = ? WHERE id = ?");
                    $stmt->execute([$title, $content, $image, $id]);
                    header('Location: news.php?success=1');
                    exit;
                    break;

                case 'delete':
                    $id = $_POST['id'] ?? 0;
                    
                    // Get image filename before deleting
                    $stmt = $pdo->prepare("SELECT image FROM news WHERE id = ?");
                    $stmt->execute([$id]);
                    $news = $stmt->fetch();
                    
                    // Delete news
                    $stmt = $pdo->prepare("DELETE FROM news WHERE id = ?");
                    if($stmt->rowCount() > 0) {
                        // Delete image file if exists
                        if($news && $news['image'] && file_exists('../assets/images/news/' . $news['image'])) {
                            unlink('../assets/images/news/' . $news['image']);
                        }
                        header('Location: news.php?success=1');
                    } else {
                        $error = "Gagal menghapus berita";
                    }
                    exit;
                    break;
            }
        } catch(PDOException $e) {
            error_log("News management error: " . $e->getMessage());
            $error = "Terjadi kesalahan saat mengelola berita";
        }
    }
}

// Get all news
try {
    $stmt = $pdo->query("SELECT n.*, u.username as author_name 
                         FROM news n 
                         LEFT JOIN users u ON n.author_id = u.id 
                         ORDER BY n.created_at DESC");
    $news = $stmt->fetchAll();
} catch(PDOException $e) {
    error_log("Error fetching news: " . $e->getMessage());
    $error = "Terjadi kesalahan saat mengambil data berita";
}
require_once 'includes/header.php';
?>

                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h5 class="card-title mb-0"><?php echo $title; ?></h5>
                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addNewsModal">
                                <i class="fas fa-plus me-2"></i>Tambah Berita
                            </button>
                        </div>

                        <?php if($error): ?>
                        
                        <?php endif; ?>

                        <?php if(isset($_GET['success']) && $_GET['success'] == 1): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            Berhasil <?php echo $edit_modal ? 'mengupdate' : 'menambah'; ?> berita!
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                        <?php endif; ?>

                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Judul</th>
                                        <th>Penulis</th>
                                        <th>Isi</th>
                                        <th>Gambar</th>
                                        <th>Tanggal Dibuat</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($news as $index => $item): ?>
                                    <tr>
                                        <td><?php echo $index + 1; ?></td>
                                        <td><?php echo htmlspecialchars($item['title']); ?></td>
                                        <td><?php echo htmlspecialchars($item['author_name'] ?? 'Admin'); ?></td>
                                        <td><?php echo htmlspecialchars(substr(strip_tags($item['content']), 0, 100)) . (strlen(strip_tags($item['content'])) > 100 ? '...' : ''); ?></td>
                                        <td>
                                            <?php if($item['image']): ?>
                                            <img src="../assets/images/news/<?php echo htmlspecialchars($item['image']); ?>" 
                                                 alt="<?php echo htmlspecialchars($item['title']); ?>" 
                                                 style="width: 100px; height: auto; border-radius: 4px;">
                                            <?php else: ?>
                                            <span class="text-muted">Tidak ada gambar</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo date('d M Y', strtotime($item['created_at'])); ?></td>
                                        <td>
                                            <button class="btn btn-sm btn-warning" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#editNewsModal"
                                                    data-id="<?php echo $item['id']; ?>"
                                                    data-title="<?php echo htmlspecialchars($item['title'], ENT_QUOTES); ?>"
                                                    data-content="<?php echo htmlspecialchars($item['content'], ENT_QUOTES); ?>"
                                                    data-image="<?php echo htmlspecialchars($item['image']); ?>">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="btn btn-sm btn-danger" 
                                                    onclick="deleteItem(<?php echo $item['id']; ?>, 'delete_news')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                            <form id="deleteForm<?php echo $item['id']; ?>" 
                                                  action="news.php" 
                                                  method="post" 
                                                  style="display: none;">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="id" value="<?php echo $item['id']; ?>">
                                            </form>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                    <?php if(empty($news)): ?>
                                    <tr>
                                        <td colspan="7" class="text-center">Tidak ada data berita</td>
                                    </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>

                <?php if($error): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?php echo htmlspecialchars($error); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php endif; ?>

    <!-- Add News Modal -->
    <div class="modal fade" id="addNewsModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form action="news.php" method="post" enctype="multipart/form-data">
                    <div class="modal-header">
                        <h5 class="modal-title">Tambah Berita Baru</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="action" value="add">
                        <div class="mb-3">
                            <label for="title" class="form-label">Judul Berita</label>
                            <input type="text" class="form-control" id="title" name="title" required>
                        </div>
                        <div class="mb-3">
                            <label for="content" class="form-label">Isi Berita</label>
                            <textarea class="form-control" id="content" name="content" rows="10" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="image" class="form-label">Gambar Utama</label>
                            <input type="file" class="form-control" id="image" name="image" accept="image/*">
                            <div class="form-text">Format: JPG, PNG, GIF. Maksimal 2MB</div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit News Modal -->
    <div class="modal fade" id="editNewsModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form action="news.php" method="post" enctype="multipart/form-data">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Berita</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="action" value="edit">
                        <input type="hidden" name="id" id="edit_id">
                        <input type="hidden" name="current_image" id="edit_current_image">
                        <div class="mb-3">
                            <label for="edit_title" class="form-label">Judul Berita</label>
                            <input type="text" class="form-control" id="edit_title" name="title" required>
                        </div>
                        <div class="mb-3">
                            <label for="edit_content" class="form-label">Isi Berita</label>
                            <textarea class="form-control" id="edit_content" name="content" rows="10" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="edit_image" class="form-label">Gambar Utama</label>
                            <input type="file" class="form-control" id="edit_image" name="image" accept="image/*">
                            <div class="form-text">Format: JPG, PNG, GIF. Maksimal 2MB</div>
                            <img src="" id="currentImage" style="width: 100px; height: auto; border-radius: 4px; display: none;">
                            <span id="noCurrentImage" style="display: none;">Tidak ada gambar</span>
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Handle edit modal
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize edit modal
            const editModal = document.getElementById('editNewsModal');
            if (editModal) {
                editModal.addEventListener('show.bs.modal', function(event) {
                    const button = event.relatedTarget;
                    const id = button.getAttribute('data-id');
                    const title = button.getAttribute('data-title');
                    const content = button.getAttribute('data-content');
                    const image = button.getAttribute('data-image');

                    const modal = this;
                    modal.querySelector('input[name="id"]').value = id;
                    modal.querySelector('input[name="title"]').value = title;
                    modal.querySelector('textarea[name="content"]').value = content;
                    
                    // Show current image if exists
                    const currentImage = modal.querySelector('#currentImage');
                    const noCurrentImage = modal.querySelector('#noCurrentImage');
                    if (image) {
                        currentImage.src = '../assets/images/news/' + image;
                        currentImage.style.display = 'block';
                        noCurrentImage.style.display = 'none';
                    } else {
                        currentImage.style.display = 'none';
                        noCurrentImage.style.display = 'block';
                    }
                });
            }

            // Initialize tooltips
            const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.map(function(tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
        });
    </script>
<?php require_once 'includes/footer.php'; ?>