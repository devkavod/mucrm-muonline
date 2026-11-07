CREATE TABLE IF NOT EXISTS `users` (
    `id`                INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
    `email`             VARCHAR(255)   NOT NULL,
    `password`          VARCHAR(255)  NOT NULL,
    `name`              VARCHAR(80)   NOT NULL,
    `created_at`        DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`        DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `UQ_users_email` (`email`)

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
