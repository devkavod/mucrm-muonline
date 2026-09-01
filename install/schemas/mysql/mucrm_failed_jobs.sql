-- MuCRM Queue — mucrm_failed_jobs (MySQL / MariaDB)

CREATE TABLE IF NOT EXISTS `mucrm_failed_jobs` (
    `id`        BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `queue`     VARCHAR(100)    NOT NULL,
    `payload`   LONGTEXT        NOT NULL,
    `exception` LONGTEXT        NOT NULL,
    `failed_at` DATETIME        NOT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
