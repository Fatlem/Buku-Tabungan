USE db_tabungan_sekolah;

-- Tabel Users
CREATE TABLE users (
    id_user INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    role ENUM('admin', 'nasabah', 'kepala') NOT NULL DEFAULT 'nasabah',
    foto VARCHAR(255) DEFAULT 'default.jpg',
    status ENUM('aktif', 'nonaktif') NOT NULL DEFAULT 'aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_username (username),
    INDEX idx_role (role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel Jenis Tabungan
CREATE TABLE jenis_tabungan (
    id_jenis INT AUTO_INCREMENT PRIMARY KEY,
    nama_jenis VARCHAR(50) NOT NULL,
    minimal_setor DECIMAL(15,2) DEFAULT 0,
    minimal_saldo DECIMAL(15,2) DEFAULT 0,
    keterangan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel Nasabah
CREATE TABLE nasabah (
    id_nasabah INT AUTO_INCREMENT PRIMARY KEY,
    id_user INT DEFAULT NULL,
    no_rekening VARCHAR(20) UNIQUE NOT NULL,
    nis VARCHAR(20) UNIQUE,
    nama_lengkap VARCHAR(100) NOT NULL,
    kelas VARCHAR(20),
    alamat TEXT,
    no_hp VARCHAR(15),
    nama_wali VARCHAR(100),
    id_jenis_tabungan INT NOT NULL,
    saldo DECIMAL(15,2) DEFAULT 0,
    tanggal_buka DATE NOT NULL,
    status ENUM('aktif', 'nonaktif') NOT NULL DEFAULT 'aktif',
    foto VARCHAR(255) DEFAULT 'default.jpg',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_user) REFERENCES users(id_user) ON DELETE SET NULL,
    FOREIGN KEY (id_jenis_tabungan) REFERENCES jenis_tabungan(id_jenis),
    INDEX idx_no_rekening (no_rekening),
    INDEX idx_nis (nis),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel Transaksi
CREATE TABLE transaksi (
    id_transaksi INT AUTO_INCREMENT PRIMARY KEY,
    no_transaksi VARCHAR(30) UNIQUE NOT NULL,
    id_nasabah INT NOT NULL,
    tanggal_transaksi DATETIME NOT NULL,
    jenis_transaksi ENUM('setor', 'tarik') NOT NULL,
    nominal DECIMAL(15,2) NOT NULL,
    saldo_sebelum DECIMAL(15,2) NOT NULL,
    saldo_sesudah DECIMAL(15,2) NOT NULL,
    keterangan TEXT,
    id_petugas INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_nasabah) REFERENCES nasabah(id_nasabah) ON DELETE CASCADE,
    FOREIGN KEY (id_petugas) REFERENCES users(id_user),
    INDEX idx_no_transaksi (no_transaksi),
    INDEX idx_tanggal (tanggal_transaksi),
    INDEX idx_jenis (jenis_transaksi)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel Activity Log
CREATE TABLE activity_log (
    id_log INT AUTO_INCREMENT PRIMARY KEY,
    id_user INT,
    aktivitas VARCHAR(255) NOT NULL,
    keterangan TEXT,
    ip_address VARCHAR(45),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_user) REFERENCES users(id_user) ON DELETE SET NULL,
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel Settings
CREATE TABLE settings (
    id_setting INT AUTO_INCREMENT PRIMARY KEY,
    key_name VARCHAR(50) UNIQUE NOT NULL,
    value TEXT,
    description VARCHAR(255),
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert Jenis Tabungan
INSERT INTO jenis_tabungan (nama_jenis, minimal_setor, minimal_saldo, keterangan) VALUES
('Tabungan Umum', 5000, 10000, 'Tabungan untuk keperluan umum siswa'),
('Tabungan Wajib', 10000, 0, 'Tabungan wajib bulanan'),
('Tabungan Qurban', 20000, 0, 'Tabungan khusus untuk qurban');

-- Insert Admin (password: admin123)
INSERT INTO users (username, password, nama_lengkap, email, role) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 'admin@sekolah.com', 'admin');

-- Insert Settings
INSERT INTO settings (key_name, value, description) VALUES
('nama_sekolah', 'SD Nusantara', 'Nama Sekolah'),
('alamat_sekolah', 'Jl. Pendidikan No. 123, Jakarta', 'Alamat Sekolah'),
('minimal_setor_default', '5000', 'Minimal setoran default'),
('minimal_saldo_default', '10000', 'Minimal saldo yang harus tersisa');