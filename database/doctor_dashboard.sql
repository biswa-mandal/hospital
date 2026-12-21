-- Run once after admin_portal.sql. Existing listings remain under hospital control.
ALTER TABLE doctors
    ADD account_id INT NULL,
    ADD UNIQUE KEY doctor_account (account_id),
    ADD CONSTRAINT doctor_login FOREIGN KEY (account_id) REFERENCES register(id);

ALTER TABLE appointments
    ADD confirmed_by INT NULL,
    ADD confirmed_at TIMESTAMP NULL DEFAULT NULL,
    ADD CONSTRAINT appointment_approver FOREIGN KEY (confirmed_by) REFERENCES register(id),
    ADD INDEX doctor_schedule (doctor_id, status, appointment_date, appointment_time);
