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
    admin_id INT NOT NULL,
    ukm_id INT NOT NULL,
    FOREIGN KEY (admin_id) REFERENCES admin(id),
    FOREIGN KEY (ukm_id) REFERENCES ukm(id)
);
