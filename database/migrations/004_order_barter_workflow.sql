-- ReUse: chay sau 001_bao_features.sql, 002_notifications_chat.sql, 003_password_reset.sql
-- Sao luu database cs403 truoc khi chay. KHONG xoa du lieu cu.
USE `cs403`;
ALTER TABLE `barter_requests`
  MODIFY COLUMN `status` ENUM('pending','accepted','review','rejected','completed') NOT NULL DEFAULT 'pending';
