CREATE TABLE IF NOT EXISTS `planning_sheet_links` (
  `year` SMALLINT UNSIGNED NOT NULL PRIMARY KEY,
  `satker_url` VARCHAR(2048) NULL,
  `individu_url` VARCHAR(2048) NULL,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `planning_sheet_links` (`year`, `satker_url`, `individu_url`, `created_at`, `updated_at`) VALUES
(2025, 'https://docs.google.com/spreadsheets/d/1GLLed3m2P80-UHr7RXsskeNromd8gRVt/edit', NULL, NOW(), NOW()),
(2026, 'https://docs.google.com/spreadsheets/d/1WPEQJLymh8BGgK8qTuTXibmE_LOvLuAu/edit', 'https://docs.google.com/spreadsheets/d/1MME8WH3gcp-WLplzN5j6frUZHbNjtgSR/edit', NOW(), NOW()),
(2027, NULL, NULL, NOW(), NOW()),
(2028, NULL, NULL, NOW(), NOW());
