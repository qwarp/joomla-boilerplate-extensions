--
-- MySQL and MariaDB. "#__" is replaced by the table prefix.
--
CREATE TABLE IF NOT EXISTS `#__plg_content_qwboilerplate` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `content_id` int unsigned NOT NULL,
  `visitor_hash` char(64) NOT NULL,
  `vote` tinyint NOT NULL DEFAULT 0,
  `created` datetime NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `idx_content_visitor` (`content_id`, `visitor_hash`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
