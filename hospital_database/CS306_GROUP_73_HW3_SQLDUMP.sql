
DROP DATABASE IF EXISTS hospital_db;
CREATE DATABASE IF NOT EXISTS hospital_db;
USE hospital_db;

CREATE TABLE RoomManagement (
    room_id INT PRIMARY KEY,
    availabilityallocatedto_status VARCHAR(50)
);

CREATE TABLE Patient (
    patient_id INT PRIMARY KEY,
    name VARCHAR(100),
    contact_info VARCHAR(255),
    dob DATE
);

CREATE TABLE AllocatedTo (
    patient_id INT PRIMARY KEY,
    room_id INT UNIQUE,
    FOREIGN KEY (room_id) REFERENCES RoomManagement(room_id),
    FOREIGN KEY (patient_id) REFERENCES Patient(patient_id)
);

CREATE TABLE MedicalRecord (
    record_id INT PRIMARY KEY,
    diagnosis TEXT,
    treatment TEXT,
    test_results TEXT,
    patient_id INT NOT NULL,
    FOREIGN KEY (patient_id) REFERENCES Patient(patient_id)
);

CREATE TABLE Doctor (
    doctor_id INT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    specialty VARCHAR(100),
    availability_status VARCHAR(50)
);

CREATE TABLE Prescription (
    prescription_id INT PRIMARY KEY,
    medication_name VARCHAR(255) NOT NULL,
    frequency VARCHAR(50),
    dosage VARCHAR(50),
    duration VARCHAR(50),
    doctor_id INT NOT NULL,
    patient_id INT NOT NULL,
    FOREIGN KEY (doctor_id) REFERENCES Doctor(doctor_id),
    FOREIGN KEY (patient_id) REFERENCES Patient(patient_id)
);

CREATE TABLE Appointment (
    appointment_id INT PRIMARY KEY,
    appointment_date DATE NOT NULL,
    appointment_time TIME NOT NULL,
    status VARCHAR(50) NOT NULL,
    patient_id INT NOT NULL,
    doctor_id INT NOT NULL,
    FOREIGN KEY (patient_id) REFERENCES Patient(patient_id),
    FOREIGN KEY (doctor_id) REFERENCES Doctor(doctor_id)
);

CREATE TABLE Billing (
    billing_id INT PRIMARY KEY,
    amount DECIMAL(10,2) NOT NULL,
    payment_status VARCHAR(50) NOT NULL,
    patient_id INT NOT NULL,
    Insurance_D VARCHAR(50),
    FOREIGN KEY (patient_id) REFERENCES Patient(patient_id)
);

CREATE TABLE HospitalStaff (
    staff_id INT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    role VARCHAR(50) NOT NULL
);

CREATE TABLE Assists (
    staff_id INT,
    appointment_id INT,
    PRIMARY KEY (staff_id, appointment_id),
    FOREIGN KEY (staff_id) REFERENCES HospitalStaff(staff_id),
    FOREIGN KEY (appointment_id) REFERENCES Appointment(appointment_id)
);

INSERT INTO Patient (patient_id, name, contact_info, dob)
VALUES
 (1, 'John Doe', 'john.doe@email.com', '1985-04-12'),
 (2, 'Alice Smith', 'alice.smith@email.com', '1990-07-24'),
 (3, 'Bob Johnson', 'bob.johnson@email.com', '1978-02-15'),
 (4, 'Emma Wilson', 'emma.wilson@email.com', '2000-10-05'),
 (5, 'Michael Brown', 'michael.brown@email.com', '1995-06-30'),
 (6, 'Sarah Adams', 'sarah.adams@email.com', '1982-11-20'),
 (7, 'David Clark', 'david.clark@email.com', '1999-08-14'),
 (8, 'Sophia Taylor', 'sophia.taylor@email.com', '2003-03-22'),
 (9, 'James Miller', 'james.miller@email.com', '1987-05-18'),
 (10, 'Olivia White', 'olivia.white@email.com', '1973-09-07');
INSERT INTO Doctor (doctor_id, name, specialty, availability_status)
VALUES
 (1, 'Dr. Mark Benson', 'Cardiology', 'Available'),
 (2, 'Dr. Susan Lee', 'Pediatrics', 'Unavailable'),
 (3, 'Dr. Alan Walker', 'Neurology', 'Available'),
 (4, 'Dr. Rachel Adams', 'Dermatology', 'Available'),
 (5, 'Dr. Kevin Foster', 'General Medicine', 'Unavailable'),
 (6, 'Dr. Laura Simmons', 'Orthopedics', 'Available'),
 (7, 'Dr. Daniel Carter', 'ENT', 'Available'),
 (8, 'Dr. Jessica Brooks', 'Psychiatry', 'Unavailable'),
 (9, 'Dr. William Parker', 'Endocrinology', 'Available'),
 (10, 'Dr. Emily Green', 'Gynecology', 'Available');
INSERT INTO RoomManagement (room_id, availabilityallocatedto_status)
VALUES
 (101, 'Occupied'),
 (102, 'Available'),
 (103, 'Under Maintenance'),
 (104, 'Occupied'),
 (105, 'Available'),
 (106, 'Occupied'),
 (107, 'Under Maintenance'),
 (108, 'Occupied'),
 (109, 'Available'),
 (110, 'Occupied');
INSERT INTO AllocatedTo (room_id, patient_id)
VALUES
 (101, 1),
 (102, 2),
 (103, 3),
 (104, 4),
 (105, 5),
 (106, 6),
 (107, 7),
 (108, 8),
 (109, 9),
 (110, 10);
INSERT INTO Appointment (appointment_id, appointment_date, appointment_time, status, patient_id,
doctor_id)
VALUES
 (1, '2025-06-01', '10:00:00', 'Completed', 1, 3),
 (2, '2025-06-02', '11:30:00', 'Scheduled', 2, 5),
 (3, '2025-06-03', '09:00:00', 'Canceled', 3, 2),
 (4, '2025-06-04', '13:00:00', 'Scheduled', 4, 6),
 (5, '2025-06-05', '15:30:00', 'Completed', 5, 1),
 (6, '2025-06-06', '08:00:00', 'Scheduled', 6, 9),
 (7, '2025-06-07', '12:00:00', 'Completed', 7, 4),
 (8, '2025-06-08', '14:45:00', 'Scheduled', 8, 7),
 (9, '2025-06-09', '10:30:00', 'Canceled', 9, 8),
 (10, '2025-06-10', '16:00:00', 'Scheduled', 10, 10);
INSERT INTO MedicalRecord (record_id, diagnosis, treatment, test_results, patient_id)
VALUES
 (1, 'Hypertension', 'Prescribed medication', 'BP 140/90', 1),
 (2, 'Flu', 'Rest and fluids', 'Positive for influenza', 2),
 (3, 'Diabetes', 'Insulin therapy', 'Glucose levels high', 3),
 (4, 'Allergic reaction', 'Antihistamines', 'Skin rash observed', 4),
 (5, 'Migraine', 'Painkillers', 'MRI normal', 5),
 (6, 'Fracture', 'Cast applied', 'X-ray shows break', 6),
 (7, 'Depression', 'Therapy and medication', 'Psychological evaluation', 7),
 (8, 'Asthma', 'Inhaler prescribed', 'Pulmonary function test abnormal', 8),
 (9, 'High cholesterol', 'Dietary changes', 'Blood test indicates high LDL', 9),
 (10, 'Pregnancy', 'Regular check-ups', 'Ultrasound shows healthy fetus', 10);
INSERT INTO Prescription (prescription_id, medication_name, frequency, dosage, duration, doctor_id,
patient_id)
VALUES
 (1, 'Paracetamol', '2 times a day', '500mg', '5 days', 3, 1),
 (2, 'Amoxicillin', '3 times a day', '250mg', '7 days', 5, 2),
 (3, 'Metformin', 'Once daily', '1000mg', '30 days', 2, 3),
 (4, 'Loratadine', 'Once daily', '10mg', '14 days', 6, 4),
 (5, 'Sumatriptan', 'As needed', '50mg', '10 days', 1, 5),
 (6, 'Albuterol', '2 puffs as needed', '100mcg', '30 days', 9, 6),
 (7, 'Sertraline', 'Once daily', '50mg', '90 days', 4, 7),
 (8, 'Atorvastatin', 'Once daily', '20mg', '30 days', 7, 8),
 (9, 'Lisinopril', 'Once daily', '10mg', '30 days', 8, 9),
 (10, 'Prenatal Vitamins', 'Once daily', 'Multivitamin', '9 months', 10, 10);
INSERT INTO Billing (billing_id, amount, payment_status, patient_id, Insurance_D)
VALUES
 (1, 150.00, 'Paid', 1, 'HealthFirst'),
 (2, 200.00, 'Pending', 2, 'MediCarePlus'),
 (3, 75.50, 'Paid', 3, NULL),
 (4, 300.00, 'Paid', 4, 'LifeSecure'),
 (5, 120.00, 'Pending', 5, NULL),
 (6, 500.00, 'Paid', 6, 'GuardianCare'),
 (7, 250.00, 'Pending', 7, 'PrimeHealth'),
 (8, 175.00, 'Paid', 8, NULL),
 (9, 90.00, 'Pending', 9, 'SureTrust'),
 (10, 400.00, 'Paid', 10, 'WellPath');
INSERT INTO HospitalStaff (staff_id, name, role)
VALUES
 (1, 'Nancy Hill', 'Nurse'),
 (2, 'Robert King', 'Receptionist'),
 (3, 'Angela Scott', 'Lab Technician'),
 (4, 'Michael Thompson', 'Nurse'),
 (5, 'Emily Davis', 'Pharmacist'),
 (6, 'Daniel Lewis', 'Receptionist'),
 (7, 'Olivia Brown', 'Lab Technician'),
 (8, 'James Wilson', 'Nurse'),
 (9, 'Sophia Martinez', 'Receptionist'),
 (10, 'Liam Anderson', 'Pharmacist');
INSERT INTO Assists (staff_id, appointment_id)
VALUES
 (1, 1),
 (2, 2),
 (3, 3),
 (4, 4),
 (5, 5),
 (6, 6),
 (7, 7),
 (8, 8),
 (9, 9),
 (10, 10);






-- Procedure and trigger definitions
DELIMITER $$

CREATE PROCEDURE GetPatientInfo(IN pid INT)
BEGIN
    SELECT 
        p.name AS patient_name,
        p.contact_info,
        a.room_id,
        m.diagnosis,
        COALESCE(SUM(b.amount), 0) AS total_billed
    FROM Patient p
    LEFT JOIN AllocatedTo a ON p.patient_id = a.patient_id
    LEFT JOIN MedicalRecord m ON p.patient_id = m.patient_id
    LEFT JOIN Billing b ON p.patient_id = b.patient_id
    WHERE p.patient_id = pid
    GROUP BY p.name, p.contact_info, a.room_id, m.diagnosis;
END$$

CREATE PROCEDURE GetDoctorSchedule(IN doc_id INT)
BEGIN
    SELECT 
        d.name AS doctor_name,
        d.specialty,
        a.appointment_date,
        a.appointment_time,
        a.status,
        p.name AS patient_name
    FROM Doctor d
    JOIN Appointment a ON d.doctor_id = a.doctor_id
    JOIN Patient p ON a.patient_id = p.patient_id
    WHERE d.doctor_id = doc_id
      AND a.appointment_date >= CURDATE()
    ORDER BY a.appointment_date, a.appointment_time;
END$$

CREATE PROCEDURE AssignRoomToPatient(IN pid INT)
BEGIN
    DECLARE available_room INT;
    SELECT room_id INTO available_room
    FROM RoomManagement
    WHERE availabilityallocatedto_status = 'Available'
    LIMIT 1;

    IF available_room IS NOT NULL THEN
        INSERT INTO AllocatedTo (patient_id, room_id)
        VALUES (pid, available_room);

        UPDATE RoomManagement
        SET availabilityallocatedto_status = 'Occupied'
        WHERE room_id = available_room;
    END IF;
END$$

CREATE PROCEDURE DeleteAppointment(IN appt_id INT)
BEGIN
    DELETE FROM Assists
    WHERE appointment_id = appt_id;

    DELETE FROM Appointment
    WHERE appointment_id = appt_id;
END$$

CREATE TRIGGER MarkRoomUnavailable
AFTER INSERT ON AllocatedTo
FOR EACH ROW
BEGIN
    UPDATE RoomManagement
    SET availabilityallocatedto_status = 'Occupied'
    WHERE room_id = NEW.room_id;
END$$

CREATE TRIGGER AssignRandomNurse
AFTER INSERT ON Appointment
FOR EACH ROW
BEGIN
    INSERT INTO Assists (staff_id, appointment_id)
    SELECT staff_id, NEW.appointment_id
    FROM HospitalStaff
    WHERE role = 'Nurse'
    ORDER BY RAND()
    LIMIT 1;
END$$

CREATE TRIGGER MarkRoomAvailable
AFTER DELETE ON AllocatedTo
FOR EACH ROW
BEGIN
    UPDATE RoomManagement
    SET availability_status = 'Available'
    WHERE room_id = OLD.room_id;
END$$

DELIMITER ;
