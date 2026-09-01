-- MuCRM Queue — mucrm_jobs (MySQL / MariaDB)

CREATE TABLE IF NOT EXISTS `mucrm_jobs` (
    `id`           BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `queue`        VARCHAR(100)    NOT NULL DEFAULT 'default',
    `signature`    VARCHAR(255)    NULL,
    `payload`      LONGTEXT        NOT NULL,
    `attempts`     INT             NOT NULL DEFAULT 0,
    `reserved_at`  DATETIME        NULL,
    `available_at` DATETIME        NOT NULL,
    `created_at`   DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `last_error`   LONGTEXT        NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_mucrm_jobs_signature` (`signature`),
    KEY `idx_jobs_processing` (`reserved_at`, `available_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
