<!-- Sidebar -->
<div class="sidebar">
    <div class="sidebar-header">
        <img src="../assets/images/LOGO-STEI.PNG" alt="Logo" class="logo">
        <h5>Admin Panel</h5>
    </div>
    <ul class="nav flex-column">
        <li class="nav-item">
            <a class="nav-link <?php echo (isset($current_page) && $current_page === 'dashboard') ? 'active' : ''; ?>" href="index.php">
                <i class="fas fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php echo (isset($current_page) && $current_page === 'users') ? 'active' : ''; ?>" href="users.php">
                <i class="fas fa-users"></i>
                <span>Manajemen User</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php echo (isset($current_page) && $current_page === 'news') ? 'active' : ''; ?>" href="news.php">
                <i class="fas fa-newspaper"></i>
                <span>Berita</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php echo (isset($current_page) && $current_page === 'facilities') ? 'active' : ''; ?>" href="facilities.php">
                <i class="fas fa-building"></i>
                <span>Fasilitas</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php echo (isset($current_page) && $current_page === 'lecturers') ? 'active' : ''; ?>" href="lecturers.php">
                <i class="fas fa-chalkboard-teacher"></i>
                <span>Dosen</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php echo (isset($current_page) && $current_page === 'ukm') ? 'active' : ''; ?>" href="ukm.php">
                <i class="fas fa-people-group"></i>
                <span>UKM</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php echo (isset($current_page) && $current_page === 'ppdb') ? 'active' : ''; ?>" href="ppdb.php">
                <i class="fas fa-user-graduate"></i>
                <span>PPDB</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php echo (isset($current_page) && $current_page === 'messages') ? 'active' : ''; ?>" href="messages.php">
                <i class="fas fa-envelope"></i>
                <span>Pesan</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php echo (isset($current_page) && $current_page === 'settings') ? 'active' : ''; ?>" href="settings.php">
                <i class="fas fa-cog"></i>
                <span>Pengaturan</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="logout.php">
                <i class="fas fa-sign-out-alt"></i>
                <span>Keluar</span>
            </a>
        </li>
    </ul>
</div> 