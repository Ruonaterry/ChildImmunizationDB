-- ============================================
-- Child Immunization Management System
-- Complete Database Setup Script (CLEAN VERSION)
-- ============================================

-- Drop database if exists (for clean install)
DROP DATABASE IF EXISTS child_immunization_db;

-- STEP 1: Create Database
CREATE DATABASE child_immunization_db;
USE child_immunization_db;

-- ============================================
-- STEP 2: Create Tables (without PRIMARY KEYS)
-- ============================================

-- Table 1: PARENT_GUARDIAN
CREATE TABLE PARENT_GUARDIAN (
    parent_id INT NOT NULL,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    relationship VARCHAR(20) NOT NULL,
    phone_number VARCHAR(15) NOT NULL,
    email VARCHAR(100),
    address VARCHAR(200) NOT NULL
);

-- Table 2: CHILD
CREATE TABLE CHILD (
    child_id INT NOT NULL,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    date_of_birth DATE NOT NULL,
    gender VARCHAR(10) NOT NULL,
    blood_group VARCHAR(5),
    place_of_birth VARCHAR(100),
    registration_date DATE NOT NULL,
    parent_id INT NOT NULL
);

-- Table 3: VACCINE
CREATE TABLE VACCINE (
    vaccine_id INT NOT NULL,
    vaccine_name VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    manufacturer VARCHAR(100),
    dosage VARCHAR(50),
    storage_requirements VARCHAR(200),
    recommended_age_months INT
);

-- Table 4: IMMUNIZATION_RECORD
CREATE TABLE IMMUNIZATION_RECORD (
    record_id INT NOT NULL,
    child_id INT NOT NULL,
    vaccine_id INT NOT NULL,
    date_administered DATE NOT NULL,
    healthcare_worker VARCHAR(100) NOT NULL,
    batch_number VARCHAR(50),
    next_due_date DATE,
    notes TEXT
);

-- Table 5: APPOINTMENT
CREATE TABLE APPOINTMENT (
    appointment_id INT NOT NULL,
    child_id INT NOT NULL,
    vaccine_id INT NOT NULL,
    scheduled_date DATE NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'Scheduled',
    notes TEXT
);

-- ============================================
-- STEP 3: Add Primary Key Constraints using ALTER TABLE
-- ============================================

-- Add Primary Key to PARENT_GUARDIAN table
ALTER TABLE PARENT_GUARDIAN
ADD PRIMARY KEY (parent_id);

-- Add Primary Key to CHILD table
ALTER TABLE CHILD
ADD PRIMARY KEY (child_id);

-- Add Primary Key to VACCINE table
ALTER TABLE VACCINE
ADD PRIMARY KEY (vaccine_id);

-- Add Primary Key to IMMUNIZATION_RECORD table
ALTER TABLE IMMUNIZATION_RECORD
ADD PRIMARY KEY (record_id);

-- Add Primary Key to APPOINTMENT table
ALTER TABLE APPOINTMENT
ADD PRIMARY KEY (appointment_id);

-- ============================================
-- STEP 4: Add AUTO_INCREMENT to Primary Keys
-- ============================================

ALTER TABLE PARENT_GUARDIAN MODIFY parent_id INT AUTO_INCREMENT;
ALTER TABLE CHILD MODIFY child_id INT AUTO_INCREMENT;
ALTER TABLE VACCINE MODIFY vaccine_id INT AUTO_INCREMENT;
ALTER TABLE IMMUNIZATION_RECORD MODIFY record_id INT AUTO_INCREMENT;
ALTER TABLE APPOINTMENT MODIFY appointment_id INT AUTO_INCREMENT;

-- ============================================
-- STEP 5: Add Foreign Key Constraints
-- ============================================

-- Add Foreign Key to CHILD table
ALTER TABLE CHILD
ADD CONSTRAINT fk_child_parent
FOREIGN KEY (parent_id) REFERENCES PARENT_GUARDIAN(parent_id);

-- Add Foreign Keys to IMMUNIZATION_RECORD table
ALTER TABLE IMMUNIZATION_RECORD
ADD CONSTRAINT fk_immunization_child
FOREIGN KEY (child_id) REFERENCES CHILD(child_id);

ALTER TABLE IMMUNIZATION_RECORD
ADD CONSTRAINT fk_immunization_vaccine
FOREIGN KEY (vaccine_id) REFERENCES VACCINE(vaccine_id);

-- Add Foreign Keys to APPOINTMENT table
ALTER TABLE APPOINTMENT
ADD CONSTRAINT fk_appointment_child
FOREIGN KEY (child_id) REFERENCES CHILD(child_id);

ALTER TABLE APPOINTMENT
ADD CONSTRAINT fk_appointment_vaccine
FOREIGN KEY (vaccine_id) REFERENCES VACCINE(vaccine_id);

-- ============================================
-- STEP 6: Insert Sample Data
-- ============================================

-- Insert data into PARENT_GUARDIAN table
INSERT INTO PARENT_GUARDIAN (first_name, last_name, relationship, phone_number, email, address) VALUES
('Mary', 'Johnson', 'Mother', '08012345678', 'mary.j@email.com', '12 Lagos Street, Ikeja, Lagos'),
('John', 'Okafor', 'Father', '08098765432', 'john.okafor@email.com', '45 Abuja Road, Wuse, Abuja'),
('Grace', 'Adebayo', 'Mother', '07034567890', 'grace.adebayo@email.com', '23 Garden Avenue, Ibadan, Oyo'),
('Peter', 'Eze', 'Father', '08145678901', 'peter.eze@email.com', '78 Port Harcourt Crescent, PH'),
('Sarah', 'Ibrahim', 'Mother', '09067890123', 'sarah.ibrahim@email.com', '56 Kano Close, Kano'),
('Michael', 'Bello', 'Father', '08123456789', 'michael.bello@email.com', '34 Benin Way, Benin City'),
('Elizabeth', 'Nwosu', 'Guardian', '07098765432', 'liz.nwosu@email.com', '89 Enugu Street, Enugu'),
('David', 'Akinola', 'Father', '08156789012', NULL, '67 Ilorin Road, Ilorin, Kwara');

-- Insert data into CHILD table
INSERT INTO CHILD (first_name, last_name, date_of_birth, gender, blood_group, place_of_birth, registration_date, parent_id) VALUES
('Emma', 'Johnson', '2023-05-15', 'Female', 'O+', 'General Hospital, Lagos', '2023-05-20', 1),
('Daniel', 'Okafor', '2022-08-20', 'Male', 'A+', 'National Hospital, Abuja', '2022-08-25', 2),
('Blessing', 'Adebayo', '2023-01-10', 'Female', 'B+', 'UCH, Ibadan', '2023-01-15', 3),
('Chinedu', 'Eze', '2021-11-30', 'Male', 'O-', 'UPTH, Port Harcourt', '2021-12-05', 4),
('Fatima', 'Ibrahim', '2023-03-25', 'Female', 'AB+', 'Murtala Hospital, Kano', '2023-03-30', 5),
('Samuel', 'Bello', '2022-06-12', 'Male', 'A-', 'Central Hospital, Benin', '2022-06-17', 6),
('Joy', 'Nwosu', '2023-07-08', 'Female', 'O+', 'UNTH, Enugu', '2023-07-10', 7),
('Victor', 'Akinola', '2022-02-14', 'Male', 'B+', 'General Hospital, Ilorin', '2022-02-20', 8),
('Amina', 'Ibrahim', '2021-09-05', 'Female', 'O+', 'Murtala Hospital, Kano', '2021-09-10', 5),
('Grace', 'Johnson', '2021-12-18', 'Female', 'O+', 'General Hospital, Lagos', '2021-12-20', 1);

-- Insert data into VACCINE table
INSERT INTO VACCINE (vaccine_name, description, manufacturer, dosage, storage_requirements, recommended_age_months) VALUES
('BCG', 'Bacillus Calmette-Guerin vaccine against tuberculosis', 'Serum Institute', '0.05ml', 'Store at 2-8°C', 0),
('Hepatitis B', 'Protects against Hepatitis B virus', 'GlaxoSmithKline', '0.5ml', 'Store at 2-8°C', 0),
('OPV 1', 'Oral Polio Vaccine - First dose', 'Sanofi Pasteur', '2 drops', 'Store at 2-8°C', 6),
('DPT 1', 'Diphtheria, Pertussis, Tetanus - First dose', 'Pfizer', '0.5ml', 'Store at 2-8°C', 6),
('OPV 2', 'Oral Polio Vaccine - Second dose', 'Sanofi Pasteur', '2 drops', 'Store at 2-8°C', 10),
('DPT 2', 'Diphtheria, Pertussis, Tetanus - Second dose', 'Pfizer', '0.5ml', 'Store at 2-8°C', 10),
('OPV 3', 'Oral Polio Vaccine - Third dose', 'Sanofi Pasteur', '2 drops', 'Store at 2-8°C', 14),
('DPT 3', 'Diphtheria, Pertussis, Tetanus - Third dose', 'Pfizer', '0.5ml', 'Store at 2-8°C', 14),
('Measles', 'Protects against Measles virus', 'Merck', '0.5ml', 'Store at 2-8°C', 9),
('Yellow Fever', 'Protects against Yellow Fever', 'Sanofi Pasteur', '0.5ml', 'Store at 2-8°C', 9),
('Vitamin A', 'Vitamin A supplementation', 'UNICEF', '100,000 IU', 'Store at room temperature', 6),
('Pneumococcal', 'Protects against pneumococcal disease', 'Pfizer', '0.5ml', 'Store at 2-8°C', 6);

-- Insert data into IMMUNIZATION_RECORD table
INSERT INTO IMMUNIZATION_RECORD (child_id, vaccine_id, date_administered, healthcare_worker, batch_number, next_due_date, notes) VALUES
(1, 1, '2023-05-20', 'Nurse Amina', 'BCG2023A', NULL, 'No adverse reaction'),
(1, 2, '2023-05-20', 'Nurse Amina', 'HEP2023B', NULL, 'Normal administration'),
(2, 1, '2022-08-25', 'Dr. Bello', 'BCG2022C', NULL, 'Child was calm'),
(2, 2, '2022-08-25', 'Dr. Bello', 'HEP2022D', NULL, 'No complications'),
(2, 3, '2023-02-20', 'Nurse Grace', 'OPV2023A', '2023-06-20', 'Next dose due in 4 months'),
(2, 4, '2023-02-20', 'Nurse Grace', 'DPT2023B', '2023-06-20', 'Normal reaction'),
(3, 1, '2023-01-15', 'Nurse Joy', 'BCG2023E', NULL, 'Birth dose given'),
(3, 2, '2023-01-15', 'Nurse Joy', 'HEP2023F', NULL, 'No issues'),
(4, 1, '2021-12-05', 'Dr. Okoro', 'BCG2021A', NULL, 'Administered well'),
(4, 2, '2021-12-05', 'Dr. Okoro', 'HEP2021B', NULL, 'Good response'),
(4, 3, '2022-06-05', 'Nurse Faith', 'OPV2022A', '2022-10-05', 'Second dose scheduled'),
(4, 4, '2022-06-05', 'Nurse Faith', 'DPT2022B', '2022-10-05', 'No adverse effects'),
(4, 5, '2022-10-05', 'Nurse Faith', 'OPV2022C', '2023-02-05', 'Third dose scheduled'),
(4, 6, '2022-10-05', 'Nurse Faith', 'DPT2022D', '2023-02-05', 'Normal administration'),
(5, 1, '2023-03-30', 'Dr. Hassan', 'BCG2023G', NULL, 'Birth vaccines given'),
(5, 2, '2023-03-30', 'Dr. Hassan', 'HEP2023H', NULL, 'Child responded well');

-- Insert data into APPOINTMENT table
INSERT INTO APPOINTMENT (child_id, vaccine_id, scheduled_date, status, notes) VALUES
(1, 3, '2023-11-15', 'Scheduled', 'First OPV dose at 6 months'),
(1, 4, '2023-11-15', 'Scheduled', 'First DPT dose at 6 months'),
(3, 3, '2023-07-10', 'Scheduled', 'OPV 1 due at 6 months'),
(3, 4, '2023-07-10', 'Scheduled', 'DPT 1 due at 6 months'),
(5, 3, '2023-09-25', 'Scheduled', 'First dose OPV scheduled'),
(5, 4, '2023-09-25', 'Scheduled', 'First dose DPT scheduled'),
(6, 9, '2023-03-12', 'Completed', 'Measles vaccine given'),
(7, 3, '2024-01-08', 'Scheduled', 'OPV 1 at 6 months'),
(8, 5, '2022-12-14', 'Completed', 'Second dose completed'),
(9, 7, '2022-11-05', 'Completed', 'Third OPV dose given'),
(10, 5, '2022-10-18', 'Missed', 'Parent did not show up'),
(10, 6, '2022-10-18', 'Missed', 'Rescheduled for next month');

-- ============================================
-- Database Setup Complete!
-- ============================================
