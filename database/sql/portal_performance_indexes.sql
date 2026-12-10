-- ============================================================
-- 1) نفّذ هذا على قاعدة tzqjcipe_HRMS_Mobile فقط
--    الجداول الحقيقية. تجاهل Duplicate key name إذا الفهرس موجود.
-- ============================================================

ALTER TABLE portal_users
    ADD INDEX idx_portal_users_employee (employee_id);

ALTER TABLE portal_push_subscriptions
    ADD INDEX idx_push_emp_active (employee_id, is_active);

ALTER TABLE portal_notification_recipients
    ADD INDEX idx_pnr_emp_read (employee_id, read_at);

ALTER TABLE portal_notification_recipients
    ADD INDEX idx_pnr_emp_notif (employee_id, notification_id);

ALTER TABLE portal_notifications
    ADD INDEX idx_pn_created (created_at);

-- لا تضف فهرساً على portal_employee_requests هنا: هذا فيو وليس جدولاً.


-- ============================================================
-- 2) نفّذ هذا على قاعدة tzqjcipe_HRMS (الجدول الأصلي للطلبات)
--    الفيو في الموبايل تقرأ منه تلقائياً.
-- ============================================================

ALTER TABLE portal_employee_requests
    ADD INDEX idx_req_emp_created (employee_id, created_at);

-- اختياري على جداول المصدر في HRMS إن وُجدت كجداول وليست فيوهات:
-- ALTER TABLE attendance ADD INDEX idx_att_emp_date (employee_id, date);
-- ALTER TABLE approved_salary ADD INDEX idx_sal_emp_month (employee_id, month);
