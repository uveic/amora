<?php
/**
 * Return SQL statement as a string
 */

return "
    CREATE TABLE `event_processed_user` (
        `raw_id` INT(10) UNSIGNED NOT NULL,
        `user_id`  INT(10) UNSIGNED NOT NULL,
        `session_id`  INT(10) UNSIGNED NOT NULL,
        `ip` VARCHAR(15) DEFAULT NULL,
        UNIQUE KEY `event_processed_user_raw_id_unq` (`raw_id`),
        CONSTRAINT `event_processed_user_processed_id` FOREIGN KEY (`raw_id`) REFERENCES `event_processed` (`raw_id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
";
