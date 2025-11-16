CREATE DATABASE IF NOT EXISTS `blog_db`;
USE `blog_db`;

-- BASE TABLES

CREATE TABLE IF NOT EXISTS `Users` (
	`id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
	`username` VARCHAR(60) NOT NULL UNIQUE,
	`email` VARCHAR(100) NOT NULL UNIQUE,
	`password` VARCHAR(255) NOT NULL,
	`created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
	PRIMARY KEY (`id`)
);

CREATE TABLE IF NOT EXISTS `Categories` (
	`id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
	`name` VARCHAR(100) NOT NULL UNIQUE,
	PRIMARY KEY (`id`)
);

CREATE TABLE IF NOT EXISTS `Posts` (
	`id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
	`user_id` INT UNSIGNED NOT NULL,
	`category_id` INT UNSIGNED NOT NULL,
	`title` VARCHAR(255) NOT NULL,
	`content` TEXT NOT NULL,
	`created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
	PRIMARY KEY (`id`),
	FOREIGN KEY (`user_id`)
		REFERENCES `Users` (`id`)
		ON DELETE CASCADE
		ON UPDATE CASCADE,
	FOREIGN KEY (`category_id`)
		REFERENCES `Categories` (`id`)
		ON DELETE RESTRICT
		ON UPDATE CASCADE
);

CREATE TABLE IF NOT EXISTS `Comments` (
	`id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
	`post_id` INT UNSIGNED NOT NULL,
	`user_id` INT UNSIGNED NOT NULL,
	`comment_text` TEXT NOT NULL,
	`created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
	PRIMARY KEY (`id`),
	FOREIGN KEY (`post_id`)
		REFERENCES `Posts` (`id`)
		ON DELETE CASCADE 
		ON UPDATE CASCADE,
	FOREIGN KEY (`user_id`)
		REFERENCES `Users` (`id`)
		ON DELETE CASCADE 
		ON UPDATE CASCADE
);

CREATE TABLE IF NOT EXISTS `Permissions` (
	`id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
	`name` VARCHAR(50) NOT NULL UNIQUE,
	PRIMARY KEY (`id`)
);

CREATE TABLE IF NOT EXISTS `User_Permissions` (
	`user_id` INT UNSIGNED NOT NULL,
	`permission_id` INT UNSIGNED NOT NULL,
	PRIMARY KEY (`user_id`, `permission_id`),
	FOREIGN KEY (`user_id`)
		REFERENCES `Users` (`id`)
		ON DELETE CASCADE,
	FOREIGN KEY (`permission_id`)
		REFERENCES `Permissions` (`id`)
		ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS `Activity_Log` (
	`id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
	`user_id` INT UNSIGNED NULL,
	`username` VARCHAR(60) NOT NULL,
	`ip_address` VARCHAR(45) NOT NULL,
	`page_visited` VARCHAR(255) NOT NULL,
	`timestamp` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
	PRIMARY KEY (`id`),
	FOREIGN KEY (`user_id`)
		REFERENCES `Users` (`id`)
		ON DELETE SET NULL
);


INSERT INTO `Users` (`id`, `username`, `email`, `password`) VALUES
(1, 'SommelierLeo', 'leo@vinblog.com', '$2y$12$KoLRbs6F0FgbETw3Z3CvWOXlM5HyVv4TlONPpPwp0vvjLGZ8Qflz6'),
(2, 'VineyardVisitor', 'visitor@grape.com', '$2y$12$b2nkXwqtLpvLX0lLHyawou1KQRazypI7Sqm2W.3caVNVUrQW.g/V.');

INSERT INTO `Categories` (`id`, `name`) VALUES
(1, 'Red Wines'),
(2, 'Terroir & Regions'),
(3, 'Food Pairing');

INSERT INTO `Posts` (`id`, `user_id`, `category_id`, `title`, `content`) VALUES
(1, 1, 1, 'The Bold Allure of Bordeaux', 'A deep dive into the five major regions of Bordeaux and the characteristics of their Cabernet Sauvignon blends. Understanding the difference between Left Bank and Right Bank styles.'),
(2, 2, 2, 'Exploring Volcanic Soils in Italy', 'How the rich, dark soil from Mount Etna influences the unique minerality and structure of Sicilian wines. A true taste of place.'),
(3, 1, 3, 'Perfect Match: Tacos and Riesling', 'Forget beer—the acidity and slight sweetness of a dry Riesling cuts perfectly through spicy, fatty taco fillings. An unexpected, yet brilliant, pairing guide.');

INSERT INTO `Comments` (`post_id`, `user_id`, `comment_text`) VALUES
(1, 2, 'Great article! Do you prefer Left Bank or Right Bank blends for cellaring? I lean toward Pauillac.'),
(2, 1, 'I agree, Etna Rosso is fascinating. Have you tried the Nerello Mascalese grape from that area? It''s truly unique.'),
(3, 2, 'Mind blown! I never thought to pair Riesling with Tacos. I will definitely try this weekend!');

-- Permissions
INSERT INTO `Permissions` (`name`) VALUES
('post_create'),
('post_edit_own'),
('post_edit_all'),
('post_delete_own'),
('post_delete_all'),
('comment_create'),
('comment_edit_own'),
('comment_edit_all'),
('comment_delete_own'),
('comment_delete_all'),
('user_view'),
('user_create'),
('user_edit_own'),
('user_edit_all'),
('user_delete_own'),
('user_delete_all'),
('activity_log_view');

-- User 1 (SommelierLeo) admin
INSERT INTO `User_Permissions` (`user_id`, `permission_id`)
SELECT 1, id FROM `Permissions`;

-- User 2 (VineyardVistor) client
INSERT INTO `User_Permissions` (`user_id`, `permission_id`) VALUES
(2, (SELECT id FROM `Permissions` WHERE `name` = 'post_create')),
(2, (SELECT id FROM `Permissions` WHERE `name` = 'post_edit_own')),
(2, (SELECT id FROM `Permissions` WHERE `name` = 'post_delete_own')),
(2, (SELECT id FROM `Permissions` WHERE `name` = 'comment_create')),
(2, (SELECT id FROM `Permissions` WHERE `name` = 'comment_edit_own')),
(2, (SELECT id FROM `Permissions` WHERE `name` = 'comment_delete_own')),
(2, (SELECT id FROM `Permissions` WHERE `name` = 'user_edit_own'));