-- Buat database jika belum ada
CREATE DATABASE IF NOT EXISTS stei_binamuda;
USE stei_binamuda;

-- Buat tabel users (pengguna)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    full_name VARCHAR(100) NOT NULL,
    role ENUM('admin', 'user') NOT NULL DEFAULT 'user',
    is_active BOOLEAN NOT NULL DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Buat akun admin default
INSERT INTO users (username, password, email, full_name, role, is_active)
SELECT 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@steibinamuda.ac.id', 'Administrator', 'admin', TRUE
WHERE NOT EXISTS (SELECT 1 FROM users WHERE username = 'admin');

-- Buat tabel contact_info (informasi kontak)
CREATE TABLE IF NOT EXISTS contact_info (
    id INT AUTO_INCREMENT PRIMARY KEY,
    address TEXT NOT NULL,
    phone VARCHAR(20) NOT NULL,
    email VARCHAR(100) NOT NULL,
    facebook VARCHAR(255),
    instagram VARCHAR(255),
    whatsapp VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Masukkan data kontak default
INSERT INTO contact_info (address, phone, email, facebook, instagram, whatsapp)
SELECT 'Jl. Contoh No. 123, Bandung', '081234567890', 'info@steibinamuda.ac.id', 'https://facebook.com/steibinamuda', 'https://instagram.com/steibinamuda', '081234567890'
WHERE NOT EXISTS (SELECT 1 FROM contact_info LIMIT 1);

-- Buat tabel news (berita)
CREATE TABLE IF NOT EXISTS news (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    image VARCHAR(255),
    author_id INT,
    is_published BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (author_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Insert default news
INSERT INTO news (title, content, image, created_at) VALUES
('Pembukaan Program Studi Baru', 'Kampus kami membuka program studi baru untuk tahun ajaran 2024/2025. Program studi ini dirancang untuk memenuhi kebutuhan industri dan memberikan kesempatan belajar yang lebih luas bagi calon mahasiswa.', 'news1.jpg', NOW()),
('Beasiswa Prestasi 2024', 'Program beasiswa prestasi dibuka untuk mahasiswa berprestasi. Beasiswa ini mencakup biaya pendidikan dan tunjangan bulanan.', 'news2.jpg', NOW()),
('Seminar Nasional Teknologi', 'Seminar nasional tentang perkembangan teknologi terbaru akan diselenggarakan di kampus kami. Acara ini menghadirkan pembicara dari berbagai institusi ternama.', 'news3.jpg', NOW()),
('Wisuda Periode Juni 2024', 'Wisuda periode Juni 2024 akan diselenggarakan dengan tema "Membangun Masa Depan dengan Inovasi". Acara ini akan dihadiri oleh seluruh wisudawan dan keluarga.', 'news4.jpg', NOW()),
('Pelatihan Soft Skills', 'Program pelatihan soft skills untuk mahasiswa baru akan dimulai bulan depan. Program ini bertujuan untuk meningkatkan kemampuan komunikasi dan kepemimpinan mahasiswa.', 'news5.jpg', NOW());

-- Buat tabel facilities (fasilitas)
CREATE TABLE IF NOT EXISTS facilities (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    image VARCHAR(255),
    category VARCHAR(50),
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Buat tabel lecturers (dosen)
CREATE TABLE IF NOT EXISTS lecturers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    position VARCHAR(100) NOT NULL,
    education TEXT NOT NULL,
    photo VARCHAR(255),
    email VARCHAR(100),
    linkedin VARCHAR(255),
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert default lecturers
INSERT INTO lecturers (name, education, expertise, image) VALUES
('Dr. Ahmad Hidayat, M.Kom.', 'S3 Ilmu Komputer', 'Artificial Intelligence, Machine Learning', 'dosen1.jpg'),
('Dr. Siti Aminah, M.Pd.', 'S3 Pendidikan', 'Manajemen Pendidikan, Kurikulum', 'dosen2.jpg'),
('Prof. Dr. Budi Santoso, M.Eng.', 'S3 Teknik Elektro', 'Robotika, Sistem Kontrol', 'dosen3.jpg'),
('Dr. Maya Putri, M.Si.', 'S3 Matematika', 'Statistika, Analisis Data', 'dosen4.jpg'),
('Dr. Rudi Hartono, M.T.', 'S3 Teknik Informatika', 'Jaringan Komputer, Keamanan Sistem', 'dosen5.jpg');

-- Buat tabel contact_messages (pesan kontak)
CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    subject VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Buat tabel ppdb_registrations (pendaftaran PPDB)
CREATE TABLE IF NOT EXISTS ppdb_registrations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    school VARCHAR(100) NOT NULL,
    program VARCHAR(50) NOT NULL,
    graduation_year INT NOT NULL,
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Buat tabel study_programs (program studi)
CREATE TABLE IF NOT EXISTS study_programs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    code VARCHAR(20) NOT NULL UNIQUE,
    description TEXT NOT NULL,
    degree VARCHAR(50) NOT NULL,
    duration INT NOT NULL,
    accreditation VARCHAR(10),
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Masukkan data program studi
INSERT INTO study_programs (name, code, description, degree, duration, accreditation, is_active)
SELECT 'Ekonomi Syariah', 'ES', 'Program studi yang mempelajari prinsip-prinsip ekonomi Islam, manajemen keuangan syariah, dan pengembangan bisnis berbasis syariah.', 'S.E', 4, 'B', TRUE
WHERE NOT EXISTS (SELECT 1 FROM study_programs WHERE code = 'ES');

INSERT INTO study_programs (name, code, description, degree, duration, accreditation, is_active)
SELECT 'Perbankan Syariah', 'PS', 'Program studi yang mempelajari operasional perbankan syariah, manajemen risiko syariah, dan pengembangan produk perbankan syariah.', 'S.E', 4, 'B', TRUE
WHERE NOT EXISTS (SELECT 1 FROM study_programs WHERE code = 'PS');

-- Buat tabel gallery (galeri)
CREATE TABLE IF NOT EXISTS gallery (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    image VARCHAR(255) NOT NULL,
    category VARCHAR(50),
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabel UKM
CREATE TABLE IF NOT EXISTS ukm (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    image VARCHAR(255),
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabel Galeri UKM
CREATE TABLE IF NOT EXISTS ukm_gallery (
    id INT PRIMARY KEY AUTO_INCREMENT,
    ukm_id INT,
    image VARCHAR(255),
    caption TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (ukm_id) REFERENCES ukm(id) ON DELETE CASCADE
);

-- Buat tabel settings (pengaturan)
CREATE TABLE IF NOT EXISTS settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(50) NOT NULL UNIQUE,
    setting_value TEXT NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Masukkan pengaturan default
INSERT INTO settings (setting_key, setting_value, description)
SELECT 'site_name', 'STEI Bina Muda', 'Nama website'
WHERE NOT EXISTS (SELECT 1 FROM settings WHERE setting_key = 'site_name');

INSERT INTO settings (setting_key, setting_value, description)
SELECT 'site_description', 'Sekolah Tinggi Ekonomi Islam Bina Muda', 'Deskripsi website'
WHERE NOT EXISTS (SELECT 1 FROM settings WHERE setting_key = 'site_description');

INSERT INTO settings (setting_key, setting_value, description)
SELECT 'site_keywords', 'ekonomi syariah, perbankan syariah, stie, bandung', 'Kata kunci website'
WHERE NOT EXISTS (SELECT 1 FROM settings WHERE setting_key = 'site_keywords');

INSERT INTO settings (setting_key, setting_value, description)
SELECT 'site_logo', 'LOGO-STEI.PNG', 'Logo website'
WHERE NOT EXISTS (SELECT 1 FROM settings WHERE setting_key = 'site_logo');

INSERT INTO settings (setting_key, setting_value, description)
SELECT 'site_favicon', 'favicon.ico', 'Favicon website'
WHERE NOT EXISTS (SELECT 1 FROM settings WHERE setting_key = 'site_favicon');

INSERT INTO settings (setting_key, setting_value, description)
SELECT 'footer_text', '© 2024 STEI Bina Muda. All rights reserved.', 'Teks footer'
WHERE NOT EXISTS (SELECT 1 FROM settings WHERE setting_key = 'footer_text'); 