-- Create the database and a restricted application user separately.
-- The account only needs SELECT and INSERT (and DELETE for retention jobs).
-- Use utf8mb4 for multilingual text.

CREATE TABLE IF NOT EXISTS site_visits (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    visited_at DATETIME NOT NULL,
    path VARCHAR(1024) NOT NULL,
    lang CHAR(2) NOT NULL,
    visitor_hash CHAR(64) NOT NULL,
    city VARCHAR(160) NOT NULL DEFAULT '',
    region VARCHAR(160) NOT NULL DEFAULT '',
    country VARCHAR(160) NOT NULL DEFAULT '',
    country_code CHAR(2) NOT NULL DEFAULT '',
    referer TEXT NULL,
    user_agent VARCHAR(600) NOT NULL DEFAULT '',
    INDEX site_visits_date_idx (visited_at),
    INDEX site_visits_country_idx (country_code),
    INDEX site_visits_visitor_idx (visitor_hash)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Example privacy retention job (run periodically, if desired):
-- DELETE FROM site_visits WHERE visited_at < UTC_TIMESTAMP() - INTERVAL 180 DAY;
