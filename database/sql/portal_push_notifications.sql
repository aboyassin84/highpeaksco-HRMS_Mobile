-- المصدر: جداول حقيقية في tzqjcipe_HRMS_Mobile
-- المنظومة تقرأها/تكتبها عبر views في tzqjcipe_HRMS

-- ============================================================
-- 1) نفّذ هذا على قاعدة tzqjcipe_HRMS_Mobile
-- الجداول الثلاثة الأولى موجودة عندك — لا تحوّلها إلى VIEW
-- أضف جدول اللائحة فقط
-- ============================================================

-- إن كان عمود endpoint أقصر من اللازم (اشتراك الموبايل يفشل بصمت):
ALTER TABLE `portal_push_subscriptions`
  MODIFY `endpoint` VARCHAR(768) NOT NULL;

CREATE TABLE IF NOT EXISTS `portal_company_bylaws` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(180) NOT NULL DEFAULT 'لائحة الشركة',
  `body` longtext NOT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 2) نفّذ هذا على قاعدة tzqjcipe_HRMS
-- إن وُجدت جداول بنفس الاسم هناك (فارغة) احذفها أولاً ثم أنشئ الـ views
-- DROP TABLE IF EXISTS `portal_notification_recipients`;
-- DROP TABLE IF EXISTS `portal_notifications`;
-- DROP TABLE IF EXISTS `portal_push_subscriptions`;
-- DROP TABLE IF EXISTS `portal_company_bylaws`;
-- ============================================================

CREATE OR REPLACE VIEW `portal_push_subscriptions` AS
SELECT * FROM `tzqjcipe_HRMS_Mobile`.`portal_push_subscriptions`;

CREATE OR REPLACE VIEW `portal_notifications` AS
SELECT * FROM `tzqjcipe_HRMS_Mobile`.`portal_notifications`;

CREATE OR REPLACE VIEW `portal_notification_recipients` AS
SELECT * FROM `tzqjcipe_HRMS_Mobile`.`portal_notification_recipients`;

CREATE OR REPLACE VIEW `portal_company_bylaws` AS
SELECT * FROM `tzqjcipe_HRMS_Mobile`.`portal_company_bylaws`;
