<?php
session_start();
require_once 'config/database.php';

// Cek jika form sudah disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Ambil data dari form
        $nama = $_POST['nama'] ?? '';
        $email = $_POST['email'] ?? '';
        $no_hp = $_POST['no_hp'] ?? '';
        $alamat = $_POST['alamat'] ?? '';
        $program_studi = $_POST['program_studi'] ?? '';
        $semester = $_POST['semester'] ?? '';
        $file_ktp = $_FILES['file_ktp'] ?? null;
        $file_ijazah = $_FILES['file_ijazah'] ?? null;
        $file_foto = $_FILES['file_foto'] ?? null;
        
        // Validasi data
        if (empty($nama) || empty($email) || empty($no_hp) || empty($program_studi) || empty($semester)) {
            throw new Exception('Semua field wajib diisi');
        }

        // Validasi email
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception('Format email tidak valid');
        }

        // Validasi file upload
        $allowed_types = ['image/jpeg', 'image/png', 'application/pdf'];
        $max_size = 2 * 1024 * 1024; // 2MB

        // Buat folder upload jika belum ada
        $upload_dir = 'uploads/ppdb/';
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        // Upload file KTP
        if ($file_ktp && $file_ktp['error'] === 0) {
            if (!in_array($file_ktp['type'], $allowed_types)) {
                throw new Exception('Tipe file KTP tidak diizinkan');
            }
            if ($file_ktp['size'] > $max_size) {
                throw new Exception('Ukuran file KTP terlalu besar (maks 2MB)');
            }
            $file_ktp_name = uniqid() . '_' . $file_ktp['name'];
            move_uploaded_file($file_ktp['tmp_name'], $upload_dir . $file_ktp_name);
        }

        // Upload file Ijazah
        if ($file_ijazah && $file_ijazah['error'] === 0) {
            if (!in_array($file_ijazah['type'], $allowed_types)) {
                throw new Exception('Tipe file Ijazah tidak diizinkan');
            }
            if ($file_ijazah['size'] > $max_size) {
                throw new Exception('Ukuran file Ijazah terlalu besar (maks 2MB)');
            }
            $file_ijazah_name = uniqid() . '_' . $file_ijazah['name'];
            move_uploaded_file($file_ijazah['tmp_name'], $upload_dir . $file_ijazah_name);
        }

        // Upload file Foto
        if ($file_foto && $file_foto['error'] === 0) {
            if (!in_array($file_foto['type'], $allowed_types)) {
                throw new Exception('Tipe file Foto tidak diizinkan');
            }
            if ($file_foto['size'] > $max_size) {
                throw new Exception('Ukuran file Foto terlalu besar (maks 2MB)');
            }
            $file_foto_name = uniqid() . '_' . $file_foto['name'];
            move_uploaded_file($file_foto['tmp_name'], $upload_dir . $file_foto_name);
        }

        // Insert data ke database
        $stmt = $pdo->prepare("INSERT INTO ppdb_registrations 
            (nama, email, no_hp, alamat, program_studi, semester, 
            file_ktp, file_ijazah, file_foto, status) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')");
        
        $stmt->execute([
            $nama,
            $email,
            $no_hp,
            $alamat,
            $program_studi,
            $semester,
            $file_ktp_name ?? null,
            $file_ijazah_name ?? null,
            $file_foto_name ?? null
        ]);

        // Redirect ke halaman sukses
        header('Location: ppdb_success.php');
        exit;

    } catch (Exception $e) {
        // Simpan pesan error ke session
        $_SESSION['ppdb_error'] = $e->getMessage();
        // Redirect kembali ke halaman PPDB
        header('Location: ppdb.php');
        exit;
    }
} else {
    // Jika akses langsung ke file ini
    header('Location: ppdb.php');
    exit;
}
