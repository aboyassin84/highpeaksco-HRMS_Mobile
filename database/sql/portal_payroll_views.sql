-- نفّذ هذا على قاعدة بيانات البوابة.
-- غيّر tzqjcipe_HRMS إلى اسم قاعدة منظومة الشؤون الإدارية.

CREATE OR REPLACE VIEW v_portal_payroll_previews AS
SELECT
    p.id,
    p.employee_id,
    p.project_id,
    p.month,
    p.employee_name,
    p.net_salary,
    p.currency,
    p.payload,
    p.updated_at,
    r.generated_at,
    r.is_visible
FROM tzqjcipe_HRMS.portal_payroll_previews AS p
INNER JOIN tzqjcipe_HRMS.portal_salary_release AS r
    ON r.id = p.portal_salary_release_id
WHERE r.is_visible = 1;

CREATE OR REPLACE VIEW v_approved_salary AS
SELECT
    s.id AS snapshot_id,
    a.id AS approval_id,
    a.scope AS approval_scope,
    a.batch_no,
    s.employee_id,
    s.month,
    s.employee_name,
    s.department_name,
    s.project_name,
    s.currency,
    s.attendance_days,
    s.absence_days,
    s.base_salary,
    s.original_base_salary,
    s.total_allowances,
    s.total_penalties,
    s.total_advances,
    s.total_bonuses,
    s.meal_allowance,
    s.meal_allowance_in_lyd,
    s.meal_amount_per_day,
    s.actual_attendance_days_for_meal,
    s.net_salary,
    s.net_salary_in_lyd,
    s.leave_details,
    s.penalties_details,
    s.bonuses_details,
    s.allowances_details,
    s.advances_details,
    s.snapshot_data
FROM tzqjcipe_HRMS.payroll_employee_snapshots AS s
INNER JOIN tzqjcipe_HRMS.payroll_approvals AS a
    ON a.id = s.payroll_approval_id
WHERE a.status = 'approved';
