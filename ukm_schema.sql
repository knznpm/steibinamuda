-- Create UKM table
CREATE TABLE IF NOT EXISTS ukm (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_ukm VARCHAR(100) NOT NULL,
    deskripsi TEXT,
    foto VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Create admin_ukm table for managing UKM entries
CREATE TABLE IF NOT EXISTS admin_ukm (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    ukm_id INT NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (ukm_id) REFERENCES ukm(id)
);

-- Insert sample UKM data
INSERT INTO ukm (nama_ukm, deskripsi, foto) VALUES
('UKM Robotika', 'UKM yang fokus pada pengembangan robot dan teknologi otomasi', 'ukm_robotika.jpg'),
('UKM Coding', 'UKM yang bergerak dalam pengembangan pemrograman dan teknologi informasi', 'ukm_coding.jpg'),
('UKM Desain Grafis', 'UKM yang berfokus pada pengembangan kreativitas dalam desain dan grafis', 'ukm_desain.jpg');
