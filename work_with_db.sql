DROP TABLE IF EXISTS events;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(255) NOT NULL,
    `email` VARCHAR(255) NOT NULL UNIQUE,
    `password_hash` VARCHAR(255) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY(`id`),
    UNIQUE KEY `email_unique` (`email`)
);

CREATE TABLE events (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` INT UNSIGNED,
    `topic` VARCHAR(255) NOT NULL,
    `type` ENUM('meeting', 'call', 'conference', 'task', 'other') DEFAULT 'task',
    `place` VARCHAR(255),
    `datetime` DATETIME NOT NULL,
    `duration` INT DEFAULT 60 COMMENT 'Длительность в минутах',
    `comment` TEXT,
    `status` ENUM('pending', 'completed', 'overdue') DEFAULT 'pending',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY(`id`),
    FOREIGN KEY (`user_id`) REFERENCES users(`id`) ON DELETE CASCADE,
    INDEX idx_user_status (`user_id`, `status`),
    INDEX idx_datetime (`datetime`)
);


