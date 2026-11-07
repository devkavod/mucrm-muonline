CREATE TABLE IF NOT EXISTS `users` (
    `email`             VARCHAR(10)   NOT NULL,
    `password`          VARCHAR(255)  NOT NULL,
    `name`              VARCHAR(10)   NOT NULL,
    `created_at`        DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`        DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`email`),
    UNIQUE KEY `UQ_users_email` (`email`)

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
