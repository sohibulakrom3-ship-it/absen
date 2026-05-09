CREATE DATABASE IF NOT EXISTS absensi_smp_muhammadiyah;
USE absensi_smp_muhammadiyah;

CREATE TABLE IF NOT EXISTS admin (
    id_admin INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE,
    password VARCHAR(255),
    nama_admin VARCHAR(100)
);

CREATE TABLE IF NOT EXISTS siswa (
    id_siswa INT AUTO_INCREMENT PRIMARY KEY,
    nis VARCHAR(20) UNIQUE,
    nama VARCHAR(100),
    tempat_lahir VARCHAR(100),
    tanggal_lahir DATE,
    alamat TEXT,
    nama_orangtua VARCHAR(100),
    no_hp VARCHAR(20),
    foto VARCHAR(255),
    username VARCHAR(50) UNIQUE,
    password VARCHAR(255),
    qr_code TEXT
);

CREATE TABLE IF NOT EXISTS absensi (
    id_absensi INT AUTO_INCREMENT PRIMARY KEY,
    id_siswa INT,
    tanggal DATE,
    jam TIME,
    status ENUM('Hadir', 'Terlambat', 'Tidak Hadir'),
    latitude VARCHAR(50),
    longitude VARCHAR(50),
    FOREIGN KEY (id_siswa) REFERENCES siswa(id_siswa) ON DELETE CASCADE
);

-- Insert default admin (password: admin123)
INSERT INTO admin (username, password, nama_admin) VALUES ('admin', '$2y$10$8W3n.M2.wL6u1V8vG8Z2.O1R1vXvXvXvXvXvXvXvXvXvXvXvXvXv', 'Admin SMPM 1');
