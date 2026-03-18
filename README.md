# Hospital Database Management System

A web-based hospital management system with patient records, appointments, billing, and a support ticket system. Uses PHP with MySQL for the hospital database and MongoDB for the ticketing system.

## Features

### Hospital Management (MySQL)
- **Patient Management** - Track patients with contact info and date of birth
- **Doctor Management** - Manage doctors with specialties and availability
- **Room Management** - Track hospital rooms and their availability status
- **Room Allocation** - Assign patients to rooms
- **Appointments** - Schedule appointments between patients and doctors
- **Medical Records** - Store diagnoses, treatments, and test results
- **Prescriptions** - Manage medications with dosage, frequency, and duration
- **Billing** - Handle patient billing and insurance information
- **Staff Management** - Track nurses, receptionists, lab technicians, and pharmacists

### Database Automation (Triggers)
- Automatically marks rooms as "Occupied" when a patient is allocated
- Automatically assigns a random nurse to new appointments
- Automatically marks rooms as "Available" when a patient allocation is removed

### Stored Procedures
- **GetPatientInfo** - Retrieves full patient details including room, diagnosis, and billing
- **GetDoctorSchedule** - Retrieves a doctor's upcoming appointments

### Support Ticket System (MongoDB)
- User registration and login (bcrypt-hashed passwords)
- Admin and regular user roles
- Create, view, and comment on support tickets
- Admins can resolve/close tickets
- Filter tickets by status

## Tech Stack

- PHP 7.4+
- MySQL 5.7+ (hospital database)
- MongoDB 4.0+ (ticket system)
- PHP extensions: `mysqli`, `mongodb`
