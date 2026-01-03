-- Create Database
CREATE DATABASE IF NOT EXISTS event_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE event_db;

-- USERS TABLE
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100) UNIQUE,
    password VARCHAR(255),
    role ENUM('admin','employee','manager','director','external') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO users (name,email,password,role) VALUES
('Admin User','admin@example.com','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','admin'),
('Employee One','emp1@example.com','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','employee'),
('Manager Mike','manager@example.com','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','manager'),
('Director Dave','director@example.com','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','director'),
('Guest Greg','guest@example.com','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','external');

-- EVENTS TABLE
CREATE TABLE events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150),
    description TEXT,
    start_date DATE,
    end_date DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO events (name,description,start_date,end_date) VALUES
('Soft Skills Training','Training for soft skills','2025-09-10','2025-09-12'),
('External Guest Seminar','Seminar for invited guests','2025-10-05','2025-10-05'),
('Seminar on Technology Trends','Seminar for latest technology trends','2025-10-12','2025-10-13');

-- FORM NODES (Dynamic Fields)
CREATE TABLE form_nodes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    event_id INT,
    label VARCHAR(100),
    field_name VARCHAR(100),
    field_type ENUM('text','email','number','dropdown'),
    field_options TEXT,
    required BOOLEAN DEFAULT TRUE,
    FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE
);

INSERT INTO form_nodes (event_id,label,field_name,field_type) VALUES
(1,'Department','department','text'),
(2,'Company Name','company','text');

-- QUOTAS (Per Role)
CREATE TABLE quotas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    event_id INT,
    role ENUM('employee','external','manager','director'),
    max_participants INT,
    FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE
);

INSERT INTO quotas (event_id,role,max_participants) VALUES
(1,'employee',50),
(1,'manager',10),
(2,'external',20);

-- APPROVAL BANDS
CREATE TABLE approval_bands (
    id INT AUTO_INCREMENT PRIMARY KEY,
    event_id INT,
    band_order INT,
    role ENUM('manager','director'),
    FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE
);

INSERT INTO approval_bands (event_id,band_order,role) VALUES
(1,1,'manager'),
(1,2,'director'),
(2,1,'director');

-- REGISTRATIONS
CREATE TABLE registrations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    event_id INT,
    user_id INT,
    status ENUM('pending','approved','rejected','waitlisted') DEFAULT 'pending',
    form_data TEXT,
    registered_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (event_id) REFERENCES events(id),
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- APPROVAL LOGS
CREATE TABLE approvals (
    id INT AUTO_INCREMENT PRIMARY KEY,
    registration_id INT,
    approved_by INT,
    band_id INT,
    decision ENUM('approved','rejected','skipped'),
    remarks TEXT,
    approved_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (registration_id) REFERENCES registrations(id) ON DELETE CASCADE,
    FOREIGN KEY (approved_by) REFERENCES users(id),
    FOREIGN KEY (band_id) REFERENCES approval_bands(id)
);

