-- file featuredproductspage.install.sql


CREATE TABLE IF NOT EXISTS `cot_featured_prds_page` (
  `fpp_id` int unsigned NOT NULL auto_increment,
  `fpp_from_id` int unsigned NOT NULL default '0',
  `fpp_to_id` int unsigned NOT NULL default '0',
  `fpp_order` tinyint unsigned NOT NULL default '0',
  PRIMARY KEY (`fpp_id`),
  UNIQUE KEY `unique_pair` (`fpp_from_id`,`fpp_to_id`),
  KEY `idx_from` (`fpp_from_id`),
  KEY `idx_to` (`fpp_to_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;