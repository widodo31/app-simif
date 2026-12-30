CREATE TABLE users(
	id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    email VARCHAR(100) NULL,
    role VARCHAR(30),
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    	ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;


CREATE TABLE agenda_classifications(
	id INT AUTO_INCREMENT PRIMARY KEY,
    classification_name VARCHAR(150) NOT NULL,
    kode VARCHAR(50) NOT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
    	ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uk_agenda_classification_kode (kode)
)ENGINE=INNODB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;

CREATE TABLE agenda_daily_sequences(
	id INT AUTO_INCREMENT PRIMARY KEY,
    agenda_date DATE NOT NULL,
    start_number INT NOT NULL,
    used_count INT NOT NULL DEFAULT 0,
    reserved_count INT NOT NULL DEFAULT 0,
    end_number INT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'active',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
    	ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uk_agenda_daily_date (agenda_date)
)ENGINE=INNODB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;

CREATE TABLE agenda_letters (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sequence_id INT NOT NULL,
    agenda_number INT NOT NULL,
    agenda_year YEAR NOT NULL,
    classification_id INT NOT NULL,
    description TEXT NOT NULL,
    created_by INT UNSIGNED NOT NULL,

    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    UNIQUE KEY uk_agenda_year_number (
        agenda_year,
        agenda_number
    ),

    INDEX idx_agenda_sequence_id (sequence_id),

    CONSTRAINT fk_agenda_sequence
        FOREIGN KEY (sequence_id)
        REFERENCES agenda_daily_sequences(id),

    CONSTRAINT fk_agenda_classification
        FOREIGN KEY (classification_id)
        REFERENCES agenda_classifications(id),

    CONSTRAINT fk_agenda_user
        FOREIGN KEY (created_by)
        REFERENCES users(id)

) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;



CREATE TABLE faskes (
	id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama_faskes VARCHAR(150) NOT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    	ON UPDATE CURRENT_TIMESTAMP
) ENGINE=INNODB;


CREATE TABLE permintaan_obat(
	id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    faskes_id INT UNSIGNED NOT NULL,
    keterangan_permintaan TEXT NOT NULL,
    jenis_permintaan VARCHAR(20) NOT NULL,
    status VARCHAR(30) NOT NULL,
    petugas_permintaan_id INT UNSIGNED NOT NULL,
    waktu_permintaan DATETIME NOT NULL,
    
    INDEX idx_faskes_id(faskes_id),
    INDEX idx_petugas_status_permintaan_id (petugas_permintaan_id),
    INDEX idx_status_waktu (status, waktu_permintaan),
    
    CONSTRAINT fk_permintaan_faskes
    	FOREIGN KEY (faskes_id)
    	REFERENCES faskes(id)
    	ON DELETE RESTRICT
    	ON UPDATE RESTRICT,
    
    CONSTRAINT fk_permintaa_petugas
    	FOREIGN KEY (petugas_permintaan_id)
    	REFERENCES users(id)
    	ON DELETE RESTRICT
    	ON UPDATE RESTRICT
)ENGINE INNODB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;


CREATE TABLE permintaan_obat_riwayat(
	id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    permintaan_id INT UNSIGNED NOT NULL,
    status VARCHAR(30) NOT NULL,
    petugas_id INT UNSIGNED NOT NULL,
    waktu DATETIME NOT NULL,
    alasan_pembatalan TEXT NULL,
    
    INDEX idx_permintaan_id(permintaan_id),
    
    CONSTRAINT fk_riwayat_permintaan
    	FOREIGN KEY (permintaan_id)
    	REFERENCES permintaan_obat(id)
    	ON DELETE RESTRICT
    	on UPDATE RESTRICT,
    
    CONSTRAINT fk_riwayat_petugas
    	FOREIGN KEY (petugas_id)
    	REFERENCES users(id)
    	ON DELETE RESTRICT
    	ON UPDATE RESTRICT
)ENGINE=INNODB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;