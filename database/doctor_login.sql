-- Apply once after doctor_dashboard.sql. Unlinked listings have no login until an admin adds one.
ALTER TABLE doctors
    ADD email VARCHAR(100) NULL,
    ADD password VARCHAR(255) NULL,
    ADD UNIQUE KEY doctor_email (email);

-- Copy the existing password hash, never a plain password.
UPDATE doctors d JOIN register r ON r.id = d.account_id
SET d.email = r.email, d.password = r.password
WHERE r.role = 'doctor';

-- The patient directory must only contain public profile information.
CREATE OR REPLACE SQL SECURITY INVOKER VIEW active_doctors AS
SELECT d.id, d.name, d.specialization, d.qualification, d.experience,
       d.fees, d.availability, d.image, d.is_active
FROM doctors d JOIN departments ON departments.name = d.specialization
WHERE d.is_active = 1 AND departments.is_active = 1;
