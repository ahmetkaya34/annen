-- Mevcut tabloları sil
DROP TABLE IF EXISTS `users`;
DROP TABLE IF EXISTS `activation_codes`;
DROP TABLE IF EXISTS `roles`;

-- Rolleri tutacak tablo
CREATE TABLE `roles` (
  `id` int(11) NOT NULL,
  `role_name` varchar(50) NOT NULL,
  `badge_html` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Rolleri ve rozetlerini ekle
INSERT INTO `roles` (`id`, `role_name`, `badge_html`) VALUES
(1, 'Kullanıcı', '<span class=\"text-xs font-medium me-2 px-2.5 py-0.5 rounded bg-gray-700 text-gray-300\">Kullanıcı</span>'),
(2, 'Premium', '<span class=\"text-xs font-medium me-2 px-2.5 py-0.5 rounded bg-gradient-to-r from-purple-500 to-pink-500 text-white\">Premium</span>'),
(3, 'Admin', '<span class=\"text-xs font-medium me-2 px-2.5 py-0.5 rounded bg-gradient-to-r from-red-500 to-orange-500 text-white\">Admin</span>'),
(4, 'Yönetici', '<span class=\"text-xs font-medium me-2 px-2.5 py-0.5 rounded bg-gradient-to-r from-sky-400 to-emerald-400 text-white shadow-lg shadow-cyan-500/50\">Yönetici</span>');

-- Kullanıcılar tablosu
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role_id` int(11) NOT NULL DEFAULT 1,
  `profile_picture` varchar(255) DEFAULT 'default.png',
  `banner` varchar(255) DEFAULT 'default_banner.png',
  `subscription_expires_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  KEY `role_id` (`role_id`),
  CONSTRAINT `users_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Aktivasyon kodları tablosu
CREATE TABLE `activation_codes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `code` varchar(255) NOT NULL,
  `role_id_on_use` int(11) NOT NULL DEFAULT 1,
  `is_used` tinyint(1) NOT NULL DEFAULT 0,
  `used_by_id` int(11) DEFAULT NULL,
  `used_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`),
  KEY `role_id_on_use` (`role_id_on_use`),
  CONSTRAINT `activation_codes_ibfk_1` FOREIGN KEY (`role_id_on_use`) REFERENCES `roles` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Başlangıç için farklı rollerde kodlar ekleyelim
INSERT INTO `activation_codes` (`code`, `role_id_on_use`) VALUES
('USER-CODE-123', 1),
('PREMIUM-CODE-456', 2),
('ADMIN-CODE-789', 3);
