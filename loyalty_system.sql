-- Loyalty System Schema

-- Extend users table with loyalty metrics
ALTER TABLE `users` ADD COLUMN `loyalty_points` INT DEFAULT 0;
ALTER TABLE `users` ADD COLUMN `lifetime_points` INT DEFAULT 0;
ALTER TABLE `users` ADD COLUMN `loyalty_tier` ENUM('Bronze', 'Silver', 'Gold') DEFAULT 'Bronze';

-- Table to track loyalty transactions
CREATE TABLE IF NOT EXISTS `loyalty_history` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NOT NULL,
    `order_id` INT DEFAULT NULL,
    `points` INT NOT NULL,
    `type` ENUM('earned', 'redeemed') NOT NULL,
    `description` VARCHAR(255),
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`),
    FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`)
);

-- Insert sample data reset (optional, for testing)
-- UPDATE `users` SET `loyalty_points` = 750, `lifetime_points` = 750 WHERE `id` = 1;
