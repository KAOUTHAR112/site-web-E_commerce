-- Glow E-commerce — base de démonstration publique
-- Aucune donnée personnelle réelle n'est incluse.
-- Compatible avec MySQL 8 / MariaDB 10.4+

CREATE DATABASE IF NOT EXISTS `projects`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
USE `projects`;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `ligne_commande`;
DROP TABLE IF EXISTS `commande`;
DROP TABLE IF EXISTS `users`;
DROP TABLE IF EXISTS `products`;
DROP TABLE IF EXISTS `category`;
DROP TABLE IF EXISTS `brand`;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE `brand` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `brand` (`id`, `name`) VALUES
(1, 'Estee Lauder'),
(2, 'Fenty Beauty'),
(3, 'Maybelline'),
(4, 'NARS'),
(5, 'MAC'),
(6, 'Charlotte Tilbury'),
(7, 'Dior'),
(8, 'NYX'),
(9, 'The Ordinary'),
(10, 'Drunk Elephant'),
(11, 'La Roche-Posay'),
(12, 'CeraVe'),
(13, 'Clinique'),
(14, 'Neutrogena'),
(15, 'Tatcha'),
(16, 'Olaplex'),
(17, 'Moroccanoil'),
(18, 'Pantene'),
(19, 'Briogeo'),
(20, 'Herbal Essences'),
(21, 'Living Proof'),
(22, 'Real Techniques'),
(23, 'Sigma Beauty'),
(24, 'EcoTools'),
(25, 'Sephora Collection'),
(26, 'Beautyblender'),
(27, 'Tweezerman'),
(28, 'Dyson'),
(29, 'GHD'),
(30, 'Chanel'),
(31, 'Jo Malone'),
(32, 'Yves Saint Laurent'),
(33, 'Victoria’s Secret'),
(34, 'Bath & Body Works'),
(35, 'Sol de Janeiro'),
(36, 'The Body Shop'),
(37, 'Urban Decay'),
(38, 'Huda Beauty'),
(39, 'Anastasia Beverly Hills'),
(40, 'Fresh'),
(41, 'SheaMoisture'),
(42, 'Simplehuman'),
(43, 'Fancii'),
(44, 'Conair'),
(45, 'Impressions Vanity'),
(46, 'Diptyque'),
(47, 'GlamGlow'),
(48, 'Origins'),
(49, 'Juice Beauty'),
(50, 'Herbivore Botanicals'),
(51, 'Dr. Bronner’s');

CREATE TABLE `category` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  `parent_id` int unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_category_parent` (`parent_id`),
  CONSTRAINT `fk_category_parent` FOREIGN KEY (`parent_id`) REFERENCES `category` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `category` (`id`, `name`, `parent_id`) VALUES
(1, 'Makeup', NULL),
(2, 'Hair', NULL),
(3, 'Skin Care', NULL),
(4, 'Accessory', NULL),
(5, 'Lipstick', 1),
(6, 'Mascara', 1),
(7, 'Shampoo', 2),
(8, 'Cream', 3),
(9, 'Facial Mask', 3),
(10, 'Serum & Lotion', 3),
(11, 'Organic Products', 3),
(12, 'Serums', 3),
(13, 'Lashes', 1),
(14, 'Blush', 1),
(15, 'Cleanser', 3),
(16, 'Moisturizer', 3);

CREATE TABLE `products` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) unsigned NOT NULL,
  `category` varchar(50) NOT NULL,
  `subcategory` varchar(50) NOT NULL DEFAULT '',
  `brand` varchar(100) NOT NULL DEFAULT '',
  `image_url` varchar(255) NOT NULL DEFAULT '',
  PRIMARY KEY (`id`),
  KEY `idx_products_category` (`category`),
  KEY `idx_products_brand` (`brand`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `products` (`id`, `name`, `description`, `price`, `category`, `subcategory`, `brand`, `image_url`) VALUES
(2, 'Fenty Beauty Pro Filt\'r Soft Matte Longwear Foundation', 'Soft matte, longwear foundation.', 40.00, 'Makeup', 'foundation', 'Fenty Beauty', ''),
(3, 'Maybelline Fit Me Matte + Poreless Foundation', 'Natural matte finish for normal to oily skin.', 7.99, 'Makeup', 'foundation', 'Maybelline', ''),
(4, 'NARS Natural Radiant Longwear Foundation', 'Lightweight, radiant finish foundation.', 49.00, 'Makeup', 'foundation', 'NARS', ''),
(5, 'MAC Matte Lipstick - Ruby Woo', 'Iconic matte red lipstick.', 19.00, 'Makeup', 'Lipstick', 'MAC', ''),
(6, 'Charlotte Tilbury Matte Revolution Lipstick - Pillow Talk', 'Nude-pink matte lipstick.', 34.00, 'Makeup', 'Lipstick', 'Charlotte Tilbury', ''),
(7, 'Dior Rouge Dior Lipstick', 'Long-wear couture color lipstick.', 42.00, 'Makeup', 'Lipstick', 'Dior', ''),
(8, 'NYX Professional Makeup Soft Matte Lip Cream', 'Velvety smooth matte lip cream.', 6.50, 'Makeup', 'Lipstick', 'NYX', ''),
(9, 'The Ordinary Hyaluronic Acid B5', 'Hydrating serum with hyaluronic acid.', 8.90, 'Skin Care', 'Serum & Lotion', 'The Ordinary', ''),
(10, 'Estee Lauder Advanced Night Repair Serum', 'Anti-aging night serum.', 75.00, 'Skin Care', 'Serum & Lotion', 'Estee Lauder', ''),
(11, 'Drunk Elephant C-Firma Fresh Day Serum', 'Vitamin C serum for brightening.', 78.00, 'Skin Care', 'Serum & Lotion', 'Drunk Elephant', ''),
(12, 'La Roche-Posay Hyalu B5 Serum', 'Anti-wrinkle, hydrating serum.', 29.99, 'Skin Care', 'serum', 'La Roche-Posay', ''),
(13, 'CeraVe Moisturizing Cream', 'Rich, non-greasy moisturizer.', 16.99, 'Skin Care', 'Moisturizer', 'CeraVe', ''),
(14, 'Clinique Moisture Surge 72-Hour Auto-Replenishing Hydrator', 'Gel-cream moisturizer.', 39.00, 'Skin Care', 'Moisturizer', 'Clinique', ''),
(15, 'Neutrogena Hydro Boost Water Gel', 'Lightweight, hydrating gel moisturizer.', 18.99, 'Skin Care', 'Moisturizer', 'Neutrogena', ''),
(16, 'Tatcha The Dewy Skin Cream', 'Rich cream for plump, dewy skin.', 69.00, 'Skin Care', 'moisturizer', 'Tatcha', ''),
(17, 'Olaplex No.4 Bond Maintenance Shampoo', 'Repairs and protects hair.', 30.00, 'Hair', 'Shampoo', 'Olaplex', ''),
(18, 'Moroccanoil Moisture Repair Shampoo', 'Restores moisture and strength.', 24.00, 'Hair', 'Shampoo', 'Moroccanoil', ''),
(19, 'Pantene Pro-V Daily Moisture Renewal Shampoo', 'Hydrating shampoo for daily use.', 5.99, 'Hair', 'Shampoo', 'Pantene', ''),
(20, 'Briogeo Don\'t Despair, Repair! Super Moisture Shampoo', 'Deeply hydrating shampoo.', 36.00, 'Hair', 'shampoo', 'Briogeo', ''),
(21, 'Olaplex No.5 Bond Maintenance Conditioner', 'Repairs and strengthens hair.', 30.00, 'Hair', 'conditioner', 'Olaplex', ''),
(22, 'Moroccanoil Hydrating Conditioner', 'Hydrates and detangles hair.', 24.00, 'Hair', 'conditioner', 'Moroccanoil', ''),
(23, 'Herbal Essences Hello Hydration Conditioner', 'Moisturizing conditioner with coconut.', 4.99, 'Hair', 'conditioner', 'Herbal Essences', ''),
(24, 'Living Proof Restore Conditioner', 'Restores damaged hair.', 32.00, 'Hair', 'conditioner', 'Living Proof', ''),
(25, 'Real Techniques Everyday Essentials Brush Set', '5-piece makeup brush set.', 19.99, 'accessories', 'Brushes', 'Real Techniques', ''),
(26, 'Sigma Beauty Essential Kit', '12 professional makeup brushes.', 160.00, 'accessories', 'Brushes', 'Sigma Beauty', ''),
(27, 'EcoTools Start the Day Beautifully Kit', 'Eco-friendly makeup brush set.', 12.99, 'accessories', 'Brushes', 'EcoTools', ''),
(41, 'Urban Decay Naked3 Eyeshadow Palette', '12 rose-hued neutral shades.', 54.00, 'Makeup', 'eyeshadow', 'Urban Decay', ''),
(42, 'Huda Beauty Rose Quartz Eyeshadow Palette', '18 shades inspired by rose quartz.', 67.00, 'Makeup', 'eyeshadow', 'Huda Beauty', ''),
(43, 'Anastasia Beverly Hills Soft Glam Palette', '14 shades for day-to-night looks.', 45.00, 'Makeup', 'eyeshadow', 'Anastasia Beverly Hills', ''),
(44, 'NYX Professional Makeup Ultimate Shadow Palette', '16 high-performance shades.', 18.00, 'Makeup', 'eyeshadow', 'NYX', ''),
(45, 'CeraVe Hydrating Facial Cleanser', 'Gentle cleanser for normal to dry skin.', 14.99, 'Skin Care', 'Cleanser', 'CeraVe', ''),
(46, 'La Roche-Posay Toleriane Hydrating Gentle Cleanser', 'Hydrating cleanser for sensitive skin.', 15.99, 'Skin Care', 'Cleanser', 'La Roche-Posay', ''),
(47, 'Neutrogena Ultra Gentle Hydrating Cleanser', 'Gentle cleanser for sensitive skin.', 8.99, 'Skin Care', 'Cleanser', 'Neutrogena', ''),
(48, 'Fresh Soy Face Cleanser', 'Gentle gel cleanser for all skin types.', 38.00, 'Skin Care', 'cleanser', 'Fresh', ''),
(49, 'Olaplex No.8 Bond Intense Moisture Mask', 'Moisturizing mask for damaged hair.', 30.00, 'Hair', 'hair mask', 'Olaplex', ''),
(50, 'Moroccanoil Intense Hydrating Mask', 'Deep hydration for medium to thick hair.', 38.00, 'Hair', 'hair mask', 'Moroccanoil', ''),
(51, 'Briogeo Don\'t Despair, Repair! Deep Conditioning Mask', 'Strengthens and restores moisture.', 39.00, 'Hair', 'hair mask', 'Briogeo', ''),
(52, 'SheaMoisture Manuka Honey & Mafura Oil Hair Mask', 'Intensive hydration for dry hair.', 12.99, 'Hair', 'hair mask', 'SheaMoisture', ''),
(53, 'Simplehuman Sensor Mirror', 'Tru-lux light system for perfect makeup.', 200.00, 'accessories', 'mirrors', 'Simplehuman', ''),
(54, 'Fancii LED Lighted Vanity Mirror', 'Portable mirror with LED lighting.', 39.99, 'accessories', 'mirrors', 'Fancii', ''),
(55, 'Conair Reflections LED Lighted Mirror', 'Double-sided mirror with LED lighting.', 49.99, 'accessories', 'mirrors', 'Conair', ''),
(61, 'Too Faced Better Than Sex Mascara', 'Volumizing mascara for dramatic lashes.', 28.00, 'Makeup', 'Mascara', 'Too Faced', ''),
(62, 'Maybelline Lash Sensational Mascara', 'Full fan effect for long lashes.', 9.99, 'Makeup', 'Mascara', 'Maybelline', ''),
(63, 'Benefit Cosmetics They\'re Real! Mascara', 'Lengthens and volumizes lashes.', 27.00, 'Makeup', 'Mascara', 'Benefit Cosmetics', ''),
(64, 'L\'Oreal Paris Voluminous Lash Paradise Mascara', 'Soft wavy brush for full lashes.', 10.99, 'Makeup', 'mascara', 'L\'Oreal Paris', ''),
(65, 'Origins Clear Improvement Charcoal Mask', 'Detoxifying mask with charcoal.', 27.00, 'Skin Care', 'Facial Mask', 'Origins', ''),
(66, 'GlamGlow SuperMud Clearing Treatment', 'Clears pores and fights acne.', 60.00, 'Skin Care', 'Facial Mask', 'GlamGlow', ''),
(67, 'The Body Shop Himalayan Charcoal Purifying Glow Mask', 'Purifies and refines skin.', 25.00, 'Skin Care', 'Facial Mask', 'The Body Shop', ''),
(68, 'Juice Beauty Stem Cellular Anti-Wrinkle Moisturizer', 'Organic anti-aging moisturizer.', 70.00, 'Skin Care', 'Organic Products', 'Juice Beauty', ''),
(69, 'Herbivore Botanicals Blue Tansy Mask', 'Natural exfoliating mask.', 48.00, 'Skin Care', 'Organic Products', 'Herbivore Botanicals', ''),
(70, 'Dr. Bronner\'s Organic Lavender Hand & Body Lotion', 'Organic lavender lotion.', 10.99, 'Skin Care', 'Organic Products', 'Dr. Bronner\'s', ''),
(73, 'Neutrogena Ultra Sheer Dry-Touch Sunscreen SPF 55', 'Lightweight, non-greasy sunblock for daily use.', 12.99, 'Skin Care', 'Sunblock', 'Neutrogena', 'images/sunblock-neutrogena.png'),
(74, 'La Roche-Posay Anthelios Melt-in Milk Sunscreen SPF 100', 'High SPF sunblock for sensitive skin.', 29.99, 'Skin Care', 'Sunblock', 'La Roche-Posay', 'images/sunblock-laroche.png'),
(75, 'Supergoop! Unseen Sunscreen SPF 40', 'Invisible, weightless, and scentless sunblock.', 36.00, 'Skin Care', 'Sunblock', 'Supergoop!', 'images/sunblock-supergoop.png'),
(76, 'Good Genese - Serum avec l\'acide glycolique', 'Enrichi en acide glycolique pour sublimer les peaux ternes,  par le soleil ou marques par les imperfections.\r\n', 99.90, 'Skin Care', 'Serum & Lotion', 'Good Genese', '');

CREATE TABLE `users` (
  `ID` int unsigned NOT NULL AUTO_INCREMENT,
  `NOM` varchar(50) NOT NULL,
  `PRENOM` varchar(50) NOT NULL,
  `EMAIL` varchar(100) NOT NULL,
  `PASSWORD` varchar(255) NOT NULL,
  `role` enum('admin','client') NOT NULL DEFAULT 'client',
  PRIMARY KEY (`ID`),
  UNIQUE KEY `uq_users_email` (`EMAIL`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `users` (`ID`, `NOM`, `PRENOM`, `EMAIL`, `PASSWORD`, `role`) VALUES
(1, 'Demo', 'Admin', 'admin@example.com', '$2y$12$abuokS18HV2JRWs4enXiYOv7VdInUORFLeV3pcZdjOsjYNqSVlwfe', 'admin'),
(2, 'Demo', 'Client', 'client@example.com', '$2y$12$gzipOHiUUUBfTbyV7RGuXe70xbnyivBmrZq86093Lvsse9QKcPC5i', 'client');

CREATE TABLE `commande` (
  `id_commande` int unsigned NOT NULL AUTO_INCREMENT,
  `id_client` int unsigned NOT NULL,
  `date_commande` timestamp NOT NULL DEFAULT current_timestamp(),
  `statut_commande` varchar(50) NOT NULL,
  PRIMARY KEY (`id_commande`),
  KEY `idx_commande_client` (`id_client`),
  CONSTRAINT `fk_commande_client` FOREIGN KEY (`id_client`) REFERENCES `users` (`ID`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `ligne_commande` (
  `id_commande` int unsigned NOT NULL,
  `id_produit` int unsigned NOT NULL,
  `quantite` int unsigned NOT NULL,
  `prix_unitaire` decimal(10,2) unsigned NOT NULL,
  PRIMARY KEY (`id_commande`, `id_produit`),
  KEY `idx_ligne_produit` (`id_produit`),
  CONSTRAINT `fk_ligne_commande` FOREIGN KEY (`id_commande`) REFERENCES `commande` (`id_commande`) ON DELETE CASCADE,
  CONSTRAINT `fk_ligne_produit` FOREIGN KEY (`id_produit`) REFERENCES `products` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Une commande fictive permet de démontrer l'historique.
INSERT INTO `commande` (`id_commande`, `id_client`, `date_commande`, `statut_commande`)
VALUES (1, 2, CURRENT_TIMESTAMP, 'Payée');
INSERT INTO `ligne_commande` (`id_commande`, `id_produit`, `quantite`, `prix_unitaire`)
VALUES (1, 12, 1, 29.99);
