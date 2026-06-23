-- Migration: Thêm cột CCCD vào bảng BENHNHAN nếu chưa tồn tại
-- Chạy script này trong phpMyAdmin hoặc MySQL Workbench

ALTER TABLE `benhnhan`
    ADD COLUMN IF NOT EXISTS `CCCD` varchar(20) DEFAULT NULL AFTER `MaBN`;

-- Tạo unique key tránh trùng CCCD (nếu chưa có)
-- ALTER TABLE `benhnhan` ADD UNIQUE KEY `UC_CCCD` (`CCCD`);
