<?php
session_start();
require_once '../config/database.php';

// Check if user is logged in
if(!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

// Set page title and include header after all header operations
$page_title = 'Dashboard';
require_once 'includes/header.php';

try {
    // Get statistics
    $stats = [
        'total_users' => $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn(),
        'total_news' => $pdo->query("SELECT COUNT(*) FROM news")->fetchColumn(),
        'total_facilities' => $pdo->query("SELECT COUNT(*) FROM facilities")->fetchColumn(),
        'total_lecturers' => $pdo->query("SELECT COUNT(*) FROM lecturers")->fetchColumn(),
        'total_ukm' => $pdo->query("SELECT COUNT(*) FROM ukm")->fetchColumn(),
        'total_ppdb' => $pdo->query("SELECT COUNT(*) FROM ppdb_registrations")->fetchColumn()
    ];

    // Get recent activities
    $recent = [
        'news' => $pdo->query("SELECT * FROM news ORDER BY created_at DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC),
        'users' => $pdo->query("SELECT * FROM users ORDER BY created_at DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC),
        'ppdb' => $pdo->query("SELECT * FROM ppdb_registrations ORDER BY created_at DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC)
    ];

} catch(PDOException $e) {
    $error = "Error fetching dashboard data: " . $e->getMessage();
    $stats = [
        'total_users' => 0,
        'total_news' => 0,
        'total_facilities' => 0,
        'total_lecturers' => 0,
        'total_ukm' => 0,
        'total_ppdb' => 0
    ];
    $recent = [
        'news' => [],
        'users' => [],
        'ppdb' => []
    ];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - STEI Bina Muda</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .sidebar {
            min-height: 100vh;
            background: #343a40;
            color: white;
        }
        .sidebar a {
            color: white;
            text-decoration: none;
        }
        .sidebar a:hover {
            color: #0dcaf0;
        }
        .content {
            padding: 20px;
        }
        .stat-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 sidebar p-3">
                <h3 class="mb-4">Admin Panel</h3>
                <ul class="nav flex-column">
                    <li class="nav-item mb-2">
                        <a href="dashboard.php" class="active">
                            <i class="fas fa-tachometer-alt"></i> Dashboard
                        </a>
                    </li>
                    cu
                    <li class="nav-item mb-2">
                        <a href="facilities.php">
                            <i class="fas fa-building"></i> Fasilitas
                        </a>
                    </li>
                    <li class="nav-item mb-2">
                        <a href="lecturers.php">
                            <i class="fas fa-chalkboard-teacher"></i> Dosen
                        </a>
                    </li>
                    <li class="nav-item mb-2">
                        <a href="ppdb.php">
                            <i class="fas fa-user-plus"></i> PPDB
                        </a>
                    </li>
                    <li class="nav-item mb-2">
                        <a href="contact.php">
                            <i class="fas fa-address-book"></i> Kontak
                        </a>
                    </li>
                    <li class="nav-item mb-2">
                        <a href="logout.php">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 content">
                <h2 class="mb-4">Dashboard</h2>
                
                <div class="row">
                    <div class="col-md-3">
                        <div class="stat-card">
                            <h3><?php echo $stats['total_users']; ?></h3>
                            <p class="text-muted">Total Pengguna</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card">
                            <h3><?php echo $stats['total_news']; ?></h3>
                            <p class="text-muted">Total Berita</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card">
                            <h3><?php echo $stats['total_facilities']; ?></h3>
                            <p class="text-muted">Total Fasilitas</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card">
                            <h3><?php echo $stats['total_lecturers']; ?></h3>
                            <p class="text-muted">Total Dosen</p>
                        </div>
                    </div>
                </div>

                <!-- Additional Stats -->
                <div class="row mt-4">
                    <div class="col-md-3">
                        <div class="stat-card">
                            <h3><?php echo $stats['total_ukm']; ?></h3>
                            <p class="text-muted">Total UKM</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card">
                            <h3><?php echo $stats['total_ppdb']; ?></h3>
                            <p class="text-muted">Total PPDB</p>
                        </div>
                    </div>
                </div>

                <!-- Recent News -->
                <div class="card mt-4">
                    <div class="card-header">
                        <h5 class="mb-0">Berita Terbaru</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Judul</th>
                                        <th>Tanggal</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($recent['news'] as $news) { ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($news['title']); ?></td>
                                        <td><?php echo date('d/m/Y', strtotime($news['created_at'])); ?></td>
                                        <td>
                                            <a href='edit_news.php?id=<?php echo $news['id']; ?>' class='btn btn-sm btn-primary'>Edit</a>
                                            <a href='delete_news.php?id=<?php echo $news['id']; ?>' class='btn btn-sm btn-danger' onclick='return confirm("Yakin ingin menghapus?")'>Hapus</a>
                                        </td>
                                    </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Recent PPDB -->
                <div class="card mt-4">
                    <div class="card-header">
                        <h5 class="mb-0">Pendaftaran PPDB Terbaru</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Nama</th>
                                        <th>Program</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($recent['ppdb'] as $ppdb) { ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($ppdb['full_name']); ?></td>
                                        <td><?php echo htmlspecialchars($ppdb['program']); ?></td>
                                        <td><?php echo htmlspecialchars($ppdb['status']); ?></td>
                                        <td>
                                            <a href='view_ppdb.php?id=<?php echo $ppdb['id']; ?>' class='btn btn-sm btn-info'>Detail</a>
                                            <a href='update_ppdb_status.php?id=<?php echo $ppdb['id']; ?>' class='btn btn-sm btn-primary'>Update Status</a>
                                        </td>
                                    </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Recent Users -->
                <div class="card mt-4">
                    <div class="card-header">
                        <h5 class="mb-0">Pengguna Terbaru</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Username</th>
                                        <th>Email</th>
                                        <th>Role</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($recent['users'] as $user) { ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($user['username']); ?></td>
                                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                                        <td><?php echo htmlspecialchars($user['role']); ?></td>
                                        <td>
                                            <a href='edit_user.php?id=<?php echo $user['id']; ?>' class='btn btn-sm btn-primary'>Edit</a>
                                            <a href='delete_user.php?id=<?php echo $user['id']; ?>' class='btn btn-sm btn-danger' onclick='return confirm("Yakin ingin menghapus?")'>Hapus</a>
                                        </td>
                                    </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 