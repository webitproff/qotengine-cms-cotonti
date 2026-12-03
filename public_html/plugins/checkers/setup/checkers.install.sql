-- plugins/checkers/setup/checkers.install.sql

CREATE TABLE IF NOT EXISTS `cot_checkers_games` (
  `game_id` INT(11) NOT NULL AUTO_INCREMENT,
  `player1_id` INT(11) NOT NULL DEFAULT 0,
  `player2_id` INT(11) DEFAULT NULL,
  `board` TEXT NOT NULL,
  `status` ENUM('waiting','active','finished') NOT NULL DEFAULT 'waiting',
  `turn` TINYINT(4) NOT NULL DEFAULT 1,
  `winner_id` INT(11) DEFAULT NULL,
  `must_continue` VARCHAR(16) DEFAULT NULL,
  `created_at` DATETIME NOT NULL,
  `updated_at` DATETIME NOT NULL,
  PRIMARY KEY (`game_id`),
  KEY `status` (`status`),
  KEY `p1` (`player1_id`),
  KEY `p2` (`player2_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `cot_checkers_stats` (
  `user_id` INT(11) NOT NULL,
  `wins` INT(11) NOT NULL DEFAULT 0,
  `losses` INT(11) NOT NULL DEFAULT 0,
  `draws` INT(11) NOT NULL DEFAULT 0,
  `rating` INT(11) NOT NULL DEFAULT 1000,
  PRIMARY KEY (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
