-- MediCore HMS Database Schema
-- Final Year Project

CREATE DATABASE IF NOT EXISTS medicore_hms;
USE medicore_hms;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(100) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','patient') DEFAULT 'patient',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE patients (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT,
  patient_id VARCHAR(20) UNIQUE,
  name VARCHAR(100) NOT NULL,
  dob DATE,
  gender ENUM('Male','Female','Other'),
  blood_group VARCHAR(5),
  phone VARCHAR(15),
  address TEXT,
  medical_history TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE doctors (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  specialization VARCHAR(100),
  phone VARCHAR(15),
  email VARCHAR(100),
  available_days VARCHAR(100),
  shift ENUM('Morning','Evening','Night'),
  status ENUM('Active','Inactive') DEFAULT 'Active'
);

CREATE TABLE appointments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  patient_id INT,
  doctor_id INT,
  appointment_date DATE,
  appointment_time TIME,
  reason TEXT,
  status ENUM('Pending','Confirmed','Completed','Cancelled') DEFAULT 'Pending',
  notes TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (patient_id) REFERENCES patients(id),
  FOREIGN KEY (doctor_id) REFERENCES doctors(id)
);

CREATE TABLE billing (
  id INT AUTO_INCREMENT PRIMARY KEY,
  invoice_no VARCHAR(20) UNIQUE,
  patient_id INT,
  appointment_id INT,
  consultation_fee DECIMAL(10,2) DEFAULT 0,
  lab_fee DECIMAL(10,2) DEFAULT 0,
  medicine_fee DECIMAL(10,2) DEFAULT 0,
  total DECIMAL(10,2),
  status ENUM('Unpaid','Paid') DEFAULT 'Unpaid',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (patient_id) REFERENCES patients(id),
  FOREIGN KEY (appointment_id) REFERENCES appointments(id)
);

CREATE TABLE lab_reports (
  id INT AUTO_INCREMENT PRIMARY KEY,
  patient_id INT,
  appointment_id INT,
  test_name VARCHAR(100),
  report_file VARCHAR(255),
  result_notes TEXT,
  status ENUM('Pending','Ready') DEFAULT 'Pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (patient_id) REFERENCES patients(id)
);

CREATE TABLE medicines (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  category VARCHAR(50),
  unit VARCHAR(20),
  price DECIMAL(10,2),
  stock_qty INT DEFAULT 0,
  min_stock INT DEFAULT 10
);

CREATE TABLE prescriptions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  appointment_id INT,
  patient_id INT,
  medicine_id INT,
  dosage VARCHAR(50),
  duration VARCHAR(50),
  qty INT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (appointment_id) REFERENCES appointments(id),
  FOREIGN KEY (patient_id) REFERENCES patients(id),
  FOREIGN KEY (medicine_id) REFERENCES medicines(id)
);

-- Default admin user (password: password)
INSERT INTO users (name, email, password, role) VALUES
('Admin', 'admin@medicore.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Sample doctors
INSERT INTO doctors (name, specialization, phone, email, available_days, shift) VALUES
('Dr. Priya Sharma', 'General Medicine', '9876543210', 'priya@medicore.com', 'Mon,Tue,Wed,Thu,Fri', 'Morning'),
('Dr. Rahul Mehta', 'Cardiology', '9876543211', 'rahul@medicore.com', 'Mon,Wed,Fri', 'Evening'),
('Dr. Anita Rao', 'Orthopedics', '9876543212', 'anita@medicore.com', 'Tue,Thu,Sat', 'Morning'),
('Dr. Suresh Patil', 'Dermatology', '9876543213', 'suresh@medicore.com', 'Mon,Tue,Thu,Fri', 'Evening');

-- Sample medicines
INSERT INTO medicines (name, category, unit, price, stock_qty, min_stock) VALUES
('Paracetamol 500mg', 'Analgesic', 'Strip', 15.00, 200, 20),
('Amoxicillin 250mg', 'Antibiotic', 'Strip', 45.00, 80, 15),
('Omeprazole 20mg', 'Antacid', 'Strip', 30.00, 5, 10),
('Cetirizine 10mg', 'Antihistamine', 'Strip', 20.00, 120, 20),
('Metformin 500mg', 'Antidiabetic', 'Strip', 35.00, 60, 15);


-- =====================================================================
-- SAMPLE DATA (for demo / viva). Delete this section for a clean install.
-- All sample patient logins use the password:  password
-- =====================================================================

-- Sample patient logins
INSERT INTO users (name, email, password, role) VALUES
('Rohan Deshmukh', 'rohan@medicore.com',  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'patient'),
('Sneha Kulkarni', 'sneha@medicore.com',  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'patient'),
('Amit Jadhav',    'amit@medicore.com',   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'patient'),
('Pooja Shinde',   'pooja@medicore.com',  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'patient');

-- Patients (user ids 2-5 = the logins above; patient 5 has no login, as if added by admin)
INSERT INTO patients (user_id, patient_id, name, dob, gender, blood_group, phone, address, medical_history) VALUES
(2, 'PAT0001', 'Rohan Deshmukh', '1992-03-14', 'Male',   'B+',  '9822011101', 'Dehugaon, Pune, Maharashtra', 'Seasonal allergies'),
(3, 'PAT0002', 'Sneha Kulkarni', '1988-11-02', 'Female', 'O+',  '9822011102', 'Alandi Road, Pune, Maharashtra', 'Mild hypertension'),
(4, 'PAT0003', 'Amit Jadhav',    '1975-07-21', 'Male',   'A+',  '9822011103', 'Dehu Road, Pune, Maharashtra', 'Type 2 diabetes'),
(5, 'PAT0004', 'Pooja Shinde',   '2001-01-30', 'Female', 'AB+', '9822011104', 'Moshi, Pune, Maharashtra', 'None'),
(NULL, 'PAT0005', 'Mahesh Pawar', '1965-09-09', 'Male',   'O-',  '9822011105', 'Chikhli, Pune, Maharashtra', 'Knee pain, previous fracture');

-- Appointments (dates are relative to today so the demo always looks current)
INSERT INTO appointments (patient_id, doctor_id, appointment_date, appointment_time, reason, status, notes) VALUES
(1, 1, DATE_SUB(CURDATE(), INTERVAL 10 DAY), '10:00:00', 'Fever and cold',            'Completed', 'Viral fever. Rest and fluids advised.'),
(2, 2, DATE_SUB(CURDATE(), INTERVAL 7 DAY),  '18:30:00', 'Blood pressure check-up',   'Completed', 'BP slightly high. Review in 2 weeks.'),
(3, 1, DATE_SUB(CURDATE(), INTERVAL 3 DAY),  '09:30:00', 'Diabetes follow-up',        'Completed', 'Sugar levels improving.'),
(4, 4, CURDATE(),                            '17:00:00', 'Skin rash',                 'Confirmed', NULL),
(5, 3, CURDATE(),                            '10:30:00', 'Knee pain',                 'Confirmed', NULL),
(1, 1, DATE_ADD(CURDATE(), INTERVAL 2 DAY),  '10:30:00', 'Follow-up visit',           'Pending',   NULL),
(2, 2, DATE_ADD(CURDATE(), INTERVAL 5 DAY),  '18:00:00', 'BP review',                 'Pending',   NULL),
(3, 1, DATE_ADD(CURDATE(), INTERVAL 7 DAY),  '09:00:00', 'HbA1c test review',         'Pending',   NULL),
(4, 4, DATE_SUB(CURDATE(), INTERVAL 15 DAY), '17:30:00', 'Acne consultation',         'Cancelled', 'Patient cancelled.');

-- Prescriptions (for completed appointments)
INSERT INTO prescriptions (appointment_id, patient_id, medicine_id, dosage, duration, qty) VALUES
(1, 1, 1, '1 tablet, 3 times a day', '5 days', 2),
(1, 1, 4, '1 tablet at night',       '5 days', 1),
(2, 2, 3, '1 tablet before breakfast', '14 days', 2),
(3, 3, 5, '1 tablet after meals, twice a day', '30 days', 4);

-- Lab reports (files can be uploaded later from the Lab page)
INSERT INTO lab_reports (patient_id, appointment_id, test_name, report_file, result_notes, status) VALUES
(1, 1, 'Complete Blood Count (CBC)', '', 'WBC slightly raised. Other values normal.',            'Ready'),
(2, 2, 'Lipid Profile',              '', 'Total cholesterol 210 mg/dL. Diet control advised.',     'Ready'),
(3, 3, 'HbA1c',                      '', 'HbA1c 7.1 %. Continue current medication.',              'Ready'),
(3, 3, 'Kidney Function Test',       '', NULL,                                                     'Pending'),
(5, 5, 'Knee X-Ray',                 '', NULL,                                                     'Pending');

-- Invoices
INSERT INTO billing (invoice_no, patient_id, appointment_id, consultation_fee, lab_fee, medicine_fee, total, status) VALUES
('INV2026000101', 1, 1, 500.00,  350.00,  60.00,  910.00,  'Paid'),
('INV2026000102', 2, 2, 800.00,  600.00,  60.00,  1460.00, 'Paid'),
('INV2026000103', 3, 3, 500.00,  450.00,  140.00, 1090.00, 'Unpaid'),
('INV2026000104', 5, NULL, 700.00, 0.00,  0.00,   700.00,  'Unpaid');
