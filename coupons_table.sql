-- Coupons Table
CREATE TABLE IF NOT EXISTS `coupons` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `code` VARCHAR(20) NOT NULL UNIQUE,
    `type` ENUM('percentage', 'fixed') NOT NULL,
    `value` DECIMAL(10, 2) NOT NULL,
    `min_order_amount` DECIMAL(10, 2) DEFAULT 0.00,
    `expiry_date` DATE,
    `usage_limit` INT DEFAULT NULL,
    `used_count` INT DEFAULT 0,
    `status` ENUM('active', 'inactive') DEFAULT 'active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert Initial Coupons
INSERT INTO `coupons` (`code`, `type`, `value`, `min_order_amount`, `expiry_date`, `usage_limit`) VALUES
('SAVE10', 'percentage', 10.00, 500.00, '2026-12-31', 100),
('WELCOME50', 'fixed', 50.00, 200.00, '2026-12-31', 50),
('Hikart15', 'percentage', 15.00, 1000.00, '2026-06-30', 20);

-- Update Orders table to support discounts
ALTER TABLE `orders` ADD COLUMN `coupon_code` VARCHAR(20) DEFAULT NULL AFTER `shipping_address`;
ALTER TABLE `orders` ADD COLUMN `discount_amount` DECIMAL(10, 2) DEFAULT 0.00 AFTER `coupon_code`;
