-- Apply once after account_appointments.sql. Existing registration dates are unknown.
ALTER TABLE register
    ADD is_active BOOLEAN NOT NULL DEFAULT TRUE,
    ADD session_version INT NOT NULL DEFAULT 1,
    ADD registered_at TIMESTAMP NULL DEFAULT NULL;

ALTER TABLE register MODIFY registered_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP;

ALTER TABLE contacts ADD is_read BOOLEAN NOT NULL DEFAULT FALSE;

CREATE TABLE departments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    description VARCHAR(500) NOT NULL DEFAULT '',
    is_active BOOLEAN NOT NULL DEFAULT TRUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO departments (name, description)
SELECT DISTINCT specialization,
    CASE specialization
        WHEN 'Cardiology' THEN 'Diagnosis, treatment and prevention of heart-related conditions.'
        WHEN 'Neurology' THEN 'Specialized care for brain and nervous system disorders.'
        WHEN 'Dermatology' THEN 'Professional treatment for skin, hair and nail conditions.'
        WHEN 'Orthopedics' THEN 'Care for bones, joints, muscles and movement problems.'
        WHEN 'Pediatrics' THEN 'Healthcare for infants, children and teenagers.'
        WHEN 'General Medicine' THEN 'Routine checkups, diagnosis and treatment of common illnesses.'
        ELSE ''
    END
FROM doctors WHERE specialization IS NOT NULL;

-- The public specialization follows a department rename without changing doctor IDs.
ALTER TABLE doctors
    ADD is_active BOOLEAN NOT NULL DEFAULT TRUE,
    ADD CONSTRAINT doctor_department FOREIGN KEY (specialization)
        REFERENCES departments(name) ON UPDATE CASCADE;

CREATE SQL SECURITY INVOKER VIEW active_doctors AS
SELECT doctors.* FROM doctors
JOIN departments ON departments.name = doctors.specialization
WHERE doctors.is_active = 1 AND departments.is_active = 1;

CREATE TABLE hospital_settings (
    id INT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    logo VARCHAR(255) NOT NULL,
    address VARCHAR(255) NOT NULL,
    phone VARCHAR(30) NOT NULL,
    email VARCHAR(100) NOT NULL,
    opening_hours VARCHAR(120) NOT NULL,
    emergency_phone VARCHAR(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO hospital_settings VALUES
(1, 'LifeSpring Hospital', 'LifeSpring Healthcare Logo.png', 'New Town, Kolkata, West Bengal, India',
 '+91 98765 43210', 'info@medicare.example', 'Open 24 hours', '112');
