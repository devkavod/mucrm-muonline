-- MuCRM 2.0 — Personal Access Tokens (MySQL / MariaDB)

CREATE TABLE IF NOT EXISTS `mucrm_api_tokens` (
    `id`             BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `tokenable_type` VARCHAR(255)    NOT NULL,
    `tokenable_id`   VARCHAR(255)    NOT NULL,
    `name`           VARCHAR(255)    NOT NULL,
    `token`          CHAR(64)        NOT NULL,
    `abilities`      JSON            NULL,
    `last_used_at`   DATETIME        NULL,
    `expires_at`     DATETIME        NULL,
    `created_at`     DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `UQ_mucrm_api_tokens_token` (`token`),
    KEY `IX_mucrm_api_tokens_tokenable` (`tokenable_type`, `tokenable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
