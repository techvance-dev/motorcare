-- MotorCare - skema database (MySQL / MariaDB, utf8mb4)
-- Impor melalui phpMyAdmin pada database "motorcare", atau: php database/install.php
-- CATATAN: atribut di bawah adalah rancangan implementasi berdasarkan enam entitas
-- yang dikonfirmasi. Cocokkan dengan Data Dictionary/ERD final jika berbeda.

SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS users (
    id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name          VARCHAR(100) NOT NULL,
    email         VARCHAR(150) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_users_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS vehicles (
    id           INT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id      INT UNSIGNED NOT NULL,
    name         VARCHAR(100) NOT NULL,
    brand        VARCHAR(60)  NOT NULL,
    model        VARCHAR(60)  NOT NULL,
    year         SMALLINT UNSIGNED NOT NULL,
    plate_number VARCHAR(20)  NULL,
    current_km   INT UNSIGNED NOT NULL DEFAULT 0,
    is_archived  TINYINT(1)   NOT NULL DEFAULT 0,
    created_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_vehicles_user (user_id),
    CONSTRAINT fk_vehicles_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- user_id NULL = jenis perawatan bawaan sistem; terisi = jenis buatan pengguna
CREATE TABLE IF NOT EXISTS maintenance_types (
    id                      INT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id                 INT UNSIGNED NULL,
    name                    VARCHAR(100) NOT NULL,
    description             VARCHAR(255) NULL,
    default_interval_km     INT UNSIGNED NULL,
    default_interval_months SMALLINT UNSIGNED NULL,
    is_active               TINYINT(1) NOT NULL DEFAULT 1,
    created_at              DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_mtypes_user (user_id),
    CONSTRAINT fk_mtypes_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS vehicle_maintenance_settings (
    id                  INT UNSIGNED NOT NULL AUTO_INCREMENT,
    vehicle_id          INT UNSIGNED NOT NULL,
    maintenance_type_id INT UNSIGNED NOT NULL,
    interval_km         INT UNSIGNED NULL,
    interval_months     SMALLINT UNSIGNED NULL,
    is_active           TINYINT(1) NOT NULL DEFAULT 1,
    updated_at          DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_vms (vehicle_id, maintenance_type_id),
    CONSTRAINT fk_vms_vehicle FOREIGN KEY (vehicle_id) REFERENCES vehicles (id) ON DELETE CASCADE,
    CONSTRAINT fk_vms_type FOREIGN KEY (maintenance_type_id) REFERENCES maintenance_types (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS odometer_logs (
    id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    vehicle_id  INT UNSIGNED NOT NULL,
    previous_km INT UNSIGNED NULL,
    new_km      INT UNSIGNED NOT NULL,
    source      ENUM('initial','manual','service','correction') NOT NULL DEFAULT 'manual',
    reason      VARCHAR(255) NULL,
    recorded_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_odo_vehicle (vehicle_id, recorded_at),
    CONSTRAINT fk_odo_vehicle FOREIGN KEY (vehicle_id) REFERENCES vehicles (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS service_records (
    id                  INT UNSIGNED NOT NULL AUTO_INCREMENT,
    vehicle_id          INT UNSIGNED NOT NULL,
    maintenance_type_id INT UNSIGNED NOT NULL,
    service_date        DATE NOT NULL,
    odometer_km         INT UNSIGNED NOT NULL,
    cost                DECIMAL(12,2) NULL,
    workshop            VARCHAR(120) NULL,
    notes               VARCHAR(500) NULL,
    is_archived         TINYINT(1) NOT NULL DEFAULT 0,
    created_at          DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_sr_vehicle (vehicle_id, service_date),
    KEY idx_sr_type (maintenance_type_id),
    CONSTRAINT fk_sr_vehicle FOREIGN KEY (vehicle_id) REFERENCES vehicles (id) ON DELETE CASCADE,
    CONSTRAINT fk_sr_type FOREIGN KEY (maintenance_type_id) REFERENCES maintenance_types (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Data awal: jenis perawatan bawaan (bisa dijalankan berulang, tidak menggandakan data)
-- Interval hanyalah acuan umum; sesuaikan dengan buku manual kendaraan.
INSERT INTO maintenance_types (user_id, name, description, default_interval_km, default_interval_months)
SELECT NULL, 'Ganti oli mesin', 'Penggantian oli mesin berkala', 2000, 3 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM maintenance_types WHERE user_id IS NULL AND name = 'Ganti oli mesin');

INSERT INTO maintenance_types (user_id, name, description, default_interval_km, default_interval_months)
SELECT NULL, 'Ganti oli gardan', 'Khusus motor matic', 8000, 12 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM maintenance_types WHERE user_id IS NULL AND name = 'Ganti oli gardan');

INSERT INTO maintenance_types (user_id, name, description, default_interval_km, default_interval_months)
SELECT NULL, 'Filter udara', 'Pembersihan/penggantian filter udara', 12000, 12 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM maintenance_types WHERE user_id IS NULL AND name = 'Filter udara');

INSERT INTO maintenance_types (user_id, name, description, default_interval_km, default_interval_months)
SELECT NULL, 'Busi', 'Pemeriksaan/penggantian busi', 8000, 12 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM maintenance_types WHERE user_id IS NULL AND name = 'Busi');

INSERT INTO maintenance_types (user_id, name, description, default_interval_km, default_interval_months)
SELECT NULL, 'Kampas rem', 'Pemeriksaan/penggantian kampas rem', 10000, 12 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM maintenance_types WHERE user_id IS NULL AND name = 'Kampas rem');

INSERT INTO maintenance_types (user_id, name, description, default_interval_km, default_interval_months)
SELECT NULL, 'Rantai/CVT (V-belt)', 'Perawatan rantai atau V-belt', 20000, 24 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM maintenance_types WHERE user_id IS NULL AND name = 'Rantai/CVT (V-belt)');

INSERT INTO maintenance_types (user_id, name, description, default_interval_km, default_interval_months)
SELECT NULL, 'Aki', 'Pemeriksaan/penggantian aki', NULL, 24 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM maintenance_types WHERE user_id IS NULL AND name = 'Aki');

INSERT INTO maintenance_types (user_id, name, description, default_interval_km, default_interval_months)
SELECT NULL, 'Ban', 'Pemeriksaan/penggantian ban', 20000, 36 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM maintenance_types WHERE user_id IS NULL AND name = 'Ban');

