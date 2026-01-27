SET FOREIGN_KEY_CHECKS=0;
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) NULL,
  `xp` int NOT NULL DEFAULT 0,
  `created_at` timestamp NULL,
  `updated_at` timestamp NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `game_histories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `game_type` varchar(255) NOT NULL,
  `xp_earned` int NOT NULL,
  `created_at` timestamp NULL,
  `updated_at` timestamp NULL,
  PRIMARY KEY (`id`),
  KEY `game_histories_user_id_index` (`user_id`),
  CONSTRAINT `game_histories_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint unsigned NULL,
  `ip_address` varchar(45) NULL,
  `user_agent` text NULL,
  `payload` longtext NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `users` (`id`,`name`,`email`,`email_verified_at`,`password`,`remember_token`,`created_at`,`updated_at`,`xp`) VALUES
(1,'amar','ululamar12@gmail.com',NULL,'$2y$12$gfWleiulJktmiFFZ8287NeKi8ZhQwGECXKxIDxvTBwIWig4s5k122',NULL,NULL,NULL,0),
(2,'baiq','silempeng071@gmail.com',NULL,'$2y$12$rE.MsPiHO.a0QvYoGjRz9OiNEdt6H7o4n.aEJ1Ce7kLfa4iPM27UK',NULL,NULL,NULL,0),
(3,'baiq','admin12@gmail.com',NULL,'$2y$12$AbX1R6SuVw8e/NTde1UjBOsuNvZk5huKUATMowEF3GAU0kebjNAse',NULL,NULL,NULL,0),
(4,'amar','abdillahamar.12@gmail.com',NULL,'$2y$12$4pDWj6VhdwyZh9wbLaQ0/eqzkrnSoyEhca029R2yp3O6PGq5h8Oju',NULL,NULL,NULL,390);
INSERT IGNORE INTO `game_histories` (`id`,`user_id`,`game_type`,`xp_earned`,`created_at`,`updated_at`) VALUES
(1,4,'Puzzle Level 1',50,NULL,NULL),
(2,4,'Puzzle Level 2',100,NULL,NULL);
INSERT IGNORE INTO `sessions` (`id`,`user_id`,`ip_address`,`user_agent`,`payload`,`last_activity`) VALUES
('9LFq7zALW5032bUUluouFoe2bzyuHMBIcvah9pJc',4,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0','YTo0OntzOjY6Il90b2tlbiI7czo0MDoibDhGcDhLeHpLM2tWcTJiR0FjM3BrOTZOT29xM3lwc3ZjMmlGaWtmUyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9kYXNoYm9hcmQiO3M6NToicm91dGUiO3M6OToiZGFzaGJvYXJkIjt9czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6NDt9',1768672709),
('67V99aphwXiaTY55qApg2B0P6AFQinZgFhTIF452',4,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0','YTo0OntzOjY6Il90b2tlbiI7czo0MDoiSm4xMFVobTg2d3p0aWlZTVp1STdtQ29tckJSaDZEZmlsVkdCUTd1cyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9kYXNoYm9hcmQiO3M6NToicm91dGUiO3M6OToiZGFzaGJvYXJkIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6NDt9',1769448683);
SET FOREIGN_KEY_CHECKS=1;
