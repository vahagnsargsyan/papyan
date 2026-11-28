-- Run once with a deployment/admin account, never with the application account.
-- The application needs INSERT on this table only; it performs no runtime DDL.
CREATE TABLE submissions (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    created_at DATETIME NOT NULL,
    settlement VARCHAR(120) NOT NULL,
    priority_1 TEXT NOT NULL,
    priority_2 TEXT NOT NULL,
    priority_3 TEXT NOT NULL,
    full_name VARCHAR(160) NOT NULL,
    consent_at DATETIME NOT NULL,
    consent_version VARCHAR(16) NOT NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
