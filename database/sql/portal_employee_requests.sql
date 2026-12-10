-- 1) نفّذ هذا أولاً على قاعدة tzqjcipe_HRMS
--    (تخطي هذه الخطوة إذا كان الجدول موجوداً بعد migrate)

CREATE TABLE IF NOT EXISTS `portal_employee_requests` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `employee_id` bigint unsigned NOT NULL,
  `project_id` bigint unsigned DEFAULT NULL,
  `category` varchar(32) NOT NULL,
  `leave_type` varchar(32) DEFAULT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `request_time` time DEFAULT NULL,
  `reason` text NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'pending',
  `decision_note` text DEFAULT NULL,
  `decided_by` bigint unsigned DEFAULT NULL,
  `decided_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `per_status_project_idx` (`status`, `project_id`),
  KEY `per_employee_idx` (`employee_id`),
  KEY `per_start_date_idx` (`start_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2) نفّذ هذا على قاعدة tzqjcipe_HRMS_Mobile
--    فيو قابلة للإدخال حتى يحفظ الموظف الطلب في جدول الشؤون مباشرة

CREATE OR REPLACE VIEW `portal_employee_requests` AS
SELECT
    `id`,
    `employee_id`,
    `project_id`,
    `category`,
    `leave_type`,
    `start_date`,
    `end_date`,
    `request_time`,
    `reason`,
    `status`,
    `decision_note`,
    `decided_by`,
    `decided_at`,
    `created_at`,
    `updated_at`
FROM `tzqjcipe_HRMS`.`portal_employee_requests`;
