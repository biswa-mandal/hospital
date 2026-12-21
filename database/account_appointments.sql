-- One-time update for the original hospital_db tables.
-- Different patients can have the same full name.
ALTER TABLE register
    ADD UNIQUE INDEX unique_email (email),
    DROP INDEX username;

-- Older appointments keep their original booking codes and have no account owner.
ALTER TABLE appointments
    ADD COLUMN user_id INT NULL,
    ADD INDEX user_appointments (user_id, id),
    ADD CONSTRAINT appointment_user FOREIGN KEY (user_id) REFERENCES register (id);
