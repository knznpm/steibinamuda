<?php
// Check if user is logged in and is admin
if(!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($title) ? $title . ' - ' : ''; ?>Panel Admin - STEI Bina Muda</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
        }
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(135deg, #0d6efd, #0056b3);
            color: white;
        }
        .sidebar .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 0.8rem 1rem;
            margin: 0.2rem 0;
            border-radius: 10px;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            color: white;
            background: rgba(255,255,255,0.1);
        }
        .main-content {
            padding: 2rem;
        }
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 0 20px rgba(0,0,0,0.05);
        }
        .stat-card {
            transition: transform 0.3s;
        }
        .stat-card:hover {
            transform: translateY(-5px);
        }
        .stat-icon {
            font-size: 2.5rem;
            opacity: 0.8;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 px-0 sidebar">
                <div class="p-3">
                    <img src="LOGO-STEI.png" alt="STEI Bina Muda" class="img-fluid mb-4" style="max-width: 50px;">
                    <h5 class="mb-4">Admin Dashboard</h5>
                    <nav class="nav flex-column">
                        <a class="nav-link <?php echo $current_page === 'dashboard' ? 'active' : ''; ?>" href="dashboard.php">
                            <i class="fas fa-home me-2"></i> Dashboard
                        </a>
                        <a class="nav-link <?php echo $current_page === 'facilities' ? 'active' : ''; ?>" href="facilities.php">
                            <i class="fas fa-building me-2"></i> Fasilitas
                        </a>
                        <a class="nav-link <?php echo $current_page === 'lecturers' ? 'active' : ''; ?>" href="lecturers.php">
                            <i class="fas fa-chalkboard-teacher me-2"></i> Dosen
                        </a>
                        <a class="nav-link <?php echo $current_page === 'ppdb' ? 'active' : ''; ?>" href="ppdb.php">
                            <i class="fas fa-user-graduate me-2"></i> PPDB
                        </a>
                        <a class="nav-link <?php echo $current_page === 'users' ? 'active' : ''; ?>" href="users.php">
                            <i class="fas fa-users me-2"></i> Manajemen User
                        </a>
                        <a class="nav-link <?php echo $current_page === 'news' ? 'active' : ''; ?>" href="news.php">
                            <i class="fas fa-newspaper me-2"></i> News
                        </a>
                         <a class="nav-link <?php echo $current_page === 'ukm' ? 'active' : ''; ?>" href="ukm.php">
                            <i class="fas fa-user-group me-2"></i> UKM
                        </a>
                        <a class="nav-link <?php echo $current_page === 'logout' ? 'active' : ''; ?>" href="logout.php">
                            <i class="fas fa-sign-out me-2"></i> Logout
                        </a>
                    </nav>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 main-content">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="mb-0"><?php echo isset($title) ? $title : 'Dashboard'; ?></h4>
                    <div>
                        <span class="text-muted">Selamat datang, <?php echo htmlspecialchars($_SESSION['admin_name']); ?></span>
                    </div>
                </div>

                <?php if(isset($error)): ?>
                
                <?php endif; ?>

                <?php if(isset($_GET['success']) && $_GET['success'] == 1): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    Berhasil <?php echo isset($edit_modal) && $edit_modal ? 'mengupdate' : 'menambah'; ?> data!
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php endif; ?>

                <!-- Content will be included here -->
