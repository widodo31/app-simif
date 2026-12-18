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
    end_number INT NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'active',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
    	ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uk_agenda_daily_date (agenda_date)
)ENGINE=INNODB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;

ALTER TABLE agenda_daily_sequences
ADD COLUMN reserved_count INT NOT NULL DEFAULT 0
AFTER used_count;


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