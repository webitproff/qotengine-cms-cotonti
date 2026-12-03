-- file featuredproductstopic.install.sql


CREATE TABLE IF NOT EXISTS `cot_featured_prds_topic` (
  `fpft_id` int unsigned NOT NULL auto_increment,
  `fpft_from_id` int unsigned NOT NULL default '0',
  `fpft_to_id` int unsigned NOT NULL default '0',
  `fpft_order` tinyint unsigned NOT NULL default '0',
  PRIMARY KEY (`fpft_id`),
  UNIQUE KEY `unique_pair` (`fpft_from_id`,`fpft_to_id`),
  KEY `idx_from` (`fpft_from_id`),
  KEY `idx_to` (`fpft_to_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;