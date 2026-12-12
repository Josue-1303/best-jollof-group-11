-- Demo menu data copied from the homepage. Prices are in EUR.
-- Confirm the Yakitori description with the team before the final demo.
CREATE DATABASE IF NOT EXISTS `puloraca_fusion` CHARACTER SET utf8mb4;
USE `puloraca_fusion`;

CREATE TABLE IF NOT EXISTS `menu` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(120) NOT NULL UNIQUE,
  `description` TEXT NOT NULL,
  `price` DECIMAL(8,2) NOT NULL,
  `image` VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Reimporting does not duplicate dishes or overwrite existing edits.
INSERT IGNORE INTO `menu` (`name`, `description`, `price`, `image`) VALUES
  ('Nigerian Jollof', 'Long grain rice, smokey tomato sauce, and sauted beef', 25.00, 'Jollof.jpg'),
  ('Beef Gyudon', 'Premium beef with modern twist', 27.50, 'Premiumbeef.jpg'),
  ('Matcha Cheesecake', 'Contemporary matcha dessert', 10.00, 'matcha.jpg'),
  ('Tempura Platter', 'Assorted seafood and vegetable tempura', 28.00, 'tempura.jpg'),
  ('Yakitori', 'Fried Octopus Balls', 28.00, 'yakitori.jpg');
