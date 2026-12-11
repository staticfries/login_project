CREATE DATABASE IF NOT EXISTS `user_auth` DEFAULT CHARACTER SET utf8mb4;
USE `user_auth`;

CREATE TABLE IF NOT EXISTS `users` (
    `id`            INT AUTO_INCREMENT PRIMARY KEY,
    `username`      VARCHAR(50)  NOT NULL UNIQUE,
    `password_hash` VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Replace the hash below with the output of hash.php
INSERT INTO `users` (`username`, `password_hash`)
VALUES ('student', 'PASTE_GENERATED_HASH_HERE');