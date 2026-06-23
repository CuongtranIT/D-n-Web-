-- Migration: add goi_kham, purchases and link hoadon to purchases

CREATE TABLE IF NOT EXISTS `goi_kham` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `code` VARCHAR(100) NOT NULL UNIQUE,
  `title` VARCHAR(255) NOT NULL,
  `price` INT NOT NULL DEFAULT 0,
  `description` TEXT,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `purchases` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `MaTaiKhoan` INT NOT NULL,
  `package_code` VARCHAR(100) NOT NULL,
  `price` INT NOT NULL DEFAULT 0,
  `payment_status` VARCHAR(30) DEFAULT 'PENDING',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  INDEX `idx_user` (`MaTaiKhoan`),
  INDEX `idx_package` (`package_code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Add MaPurchase to hoadon if missing
ALTER TABLE `hoadon` 
    ADD COLUMN IF NOT EXISTS `MaPurchase` INT DEFAULT NULL AFTER `MaPhieuKham`;

-- Optional: add FK from hoadon.MaPurchase -> purchases.id if both tables exist and you want referential integrity
-- ALTER TABLE `hoadon` ADD CONSTRAINT `FK_HoaDon_Purchase` FOREIGN KEY (`MaPurchase`) REFERENCES `purchases` (`id`);

-- Note: If your MySQL version doesn't support IF NOT EXISTS for ADD COLUMN, run a check first or run this script safely via a migration tool.
