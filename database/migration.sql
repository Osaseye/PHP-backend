-- Group Assignment Database Migration
-- Run this file in your XAMPP MySQL or create manually

-- Create Database
CREATE DATABASE IF NOT EXISTS group_assignment_db;
USE group_assignment_db;

-- Members Table
CREATE TABLE IF NOT EXISTS members (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    matric_number VARCHAR(50) UNIQUE NOT NULL,
    name VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_matric (matric_number),
    INDEX idx_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Courses Table
CREATE TABLE IF NOT EXISTS courses (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(20) UNIQUE NOT NULL,
    title VARCHAR(150) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_code (code)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Member Courses Table (Many-to-Many)
CREATE TABLE IF NOT EXISTS member_courses (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    member_id INT(11) NOT NULL,
    course_id INT(11) NOT NULL,
    FOREIGN KEY (member_id) REFERENCES members(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
    UNIQUE KEY unique_member_course (member_id, course_id),
    INDEX idx_member (member_id),
    INDEX idx_course (course_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Employees Table
CREATE TABLE IF NOT EXISTS employees (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    employee_id VARCHAR(20) UNIQUE NOT NULL,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    position VARCHAR(100) NOT NULL,
    department VARCHAR(100) NOT NULL,
    hours_worked INT(3) NOT NULL,
    hourly_rate DECIMAL(10, 2) NOT NULL,
    deductions DECIMAL(12, 2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_employee_id (employee_id),
    INDEX idx_department (department)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- GPA Table
CREATE TABLE IF NOT EXISTS gpa (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    member_id INT(11) NOT NULL UNIQUE,
    gpa DECIMAL(3, 2) NOT NULL,
    semester INT(2) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (member_id) REFERENCES members(id) ON DELETE CASCADE,
    INDEX idx_member (member_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Personal Details Table
CREATE TABLE IF NOT EXISTS personal_details (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    member_id INT(11) NOT NULL UNIQUE,
    blood_group VARCHAR(10) NOT NULL,
    state_of_origin VARCHAR(100) NOT NULL,
    phone_number VARCHAR(20) NOT NULL,
    hobbies TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (member_id) REFERENCES members(id) ON DELETE CASCADE,
    INDEX idx_member (member_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert Courses
INSERT INTO courses (code, title) VALUES
('CS101', 'Introduction to Computer Science'),
('CS202', 'Data Structures and Algorithms'),
('CS301', 'Web Development Basics'),
('MTH101', 'Calculus I'),
('MTH102', 'Calculus II'),
('PHY101', 'Physics I'),
('ENG101', 'English Composition'),
('ENG102', 'World Literature'),
('BIO101', 'Biology I'),
('GEN101', 'General Studies'),
('GEN102', 'Academic Success');

-- Insert Members
INSERT INTO members (matric_number, name) VALUES
('CS/2023/001', 'Chioma Okafor'),
('CS/2023/002', 'Emeka Nnadi'),
('CS/2023/003', 'Zainab Mohammed'),
('CS/2023/004', 'Tunde Adeyemi'),
('CS/2023/005', 'Ada Uche'),
('CS/2023/006', 'Kabir Hassan'),
('CS/2023/007', 'Ngozi Obi'),
('CS/2023/008', 'Samuel Oluwaseun'),
('CS/2023/009', 'Fatima Garba'),
('CS/2023/010', 'Chinedu Ezekiel');

-- Insert Member Courses
INSERT INTO member_courses (member_id, course_id) VALUES
(1, 1), (1, 2), (1, 4),
(2, 1), (2, 2), (2, 6),
(3, 1), (3, 7), (3, 2),
(4, 1), (4, 2), (4, 3),
(5, 1), (5, 2), (5, 10),
(6, 1), (6, 5), (6, 2),
(7, 1), (7, 2), (7, 9),
(8, 1), (8, 2), (8, 3),
(9, 1), (9, 8), (9, 2),
(10, 1), (10, 2), (10, 11);

-- Insert GPA Data
INSERT INTO gpa (member_id, gpa, semester) VALUES
(1, 3.85, 1),
(2, 3.72, 1),
(3, 3.91, 1),
(4, 3.45, 1),
(5, 4.00, 1),
(6, 3.68, 1),
(7, 3.82, 1),
(8, 3.55, 1),
(9, 3.79, 1),
(10, 3.92, 1);

-- Insert Personal Details
INSERT INTO personal_details (member_id, blood_group, state_of_origin, phone_number, hobbies) VALUES
(1, 'O+', 'Enugu', '+234-802-123-4567', 'Reading,Coding,Photography'),
(2, 'A+', 'Lagos', '+234-803-234-5678', 'Football,Gaming,Music Production'),
(3, 'B+', 'Kano', '+234-804-345-6789', 'Writing,Cooking,Traveling'),
(4, 'AB+', 'Oyo', '+234-805-456-7890', 'Sports,Design,Mentoring'),
(5, 'O-', 'Cross River', '+234-806-567-8901', 'Dancing,Volunteering,Art'),
(6, 'A-', 'Kaduna', '+234-807-678-9012', 'Cricket,Reading,Technology'),
(7, 'B-', 'Anambra', '+234-808-789-0123', 'Swimming,Painting,Debate'),
(8, 'O+', 'Osun', '+234-809-890-1234', 'Coding,Hiking,Robotics'),
(9, 'AB-', 'Katsina', '+234-810-901-2345', 'Fashion,Blogging,Fitness'),
(10, 'A+', 'Abia', '+234-811-012-3456', 'Gaming,Education,Video Production');

-- Insert Employees (80 employees)
INSERT INTO employees (employee_id, first_name, last_name, position, department, hours_worked, hourly_rate, deductions) VALUES
('EMP0001', 'John', 'Smith', 'Manager', 'IT', 40, 2500, 8000),
('EMP0002', 'Jane', 'Johnson', 'Developer', 'IT', 40, 1850, 5500),
('EMP0003', 'Michael', 'Williams', 'Developer', 'IT', 40, 1750, 5200),
('EMP0004', 'Emily', 'Brown', 'Designer', 'IT', 38, 1600, 4800),
('EMP0005', 'David', 'Jones', 'Analyst', 'Finance', 40, 1900, 5700),
('EMP0006', 'Sarah', 'Garcia', 'Manager', 'HR', 40, 2300, 7500),
('EMP0007', 'James', 'Miller', 'Specialist', 'HR', 40, 1400, 4200),
('EMP0008', 'Jessica', 'Davis', 'Coordinator', 'Operations', 40, 1200, 3600),
('EMP0009', 'Robert', 'Rodriguez', 'Supervisor', 'Operations', 40, 1550, 4800),
('EMP0010', 'Maria', 'Martinez', 'Assistant', 'Finance', 40, 1100, 3300),
('EMP0011', 'William', 'Hernandez', 'Developer', 'IT', 40, 1800, 5400),
('EMP0012', 'Linda', 'Lopez', 'Analyst', 'Finance', 40, 1950, 5850),
('EMP0013', 'Richard', 'Gonzalez', 'Manager', 'Sales', 40, 2400, 7800),
('EMP0014', 'Patricia', 'Wilson', 'Executive', 'Sales', 40, 2700, 9000),
('EMP0015', 'Joseph', 'Anderson', 'Developer', 'IT', 40, 1850, 5500),
('EMP0016', 'Jennifer', 'Thomas', 'Designer', 'IT', 38, 1650, 4950),
('EMP0017', 'Thomas', 'Taylor', 'Supervisor', 'Operations', 40, 1600, 4800),
('EMP0018', 'Lisa', 'Moore', 'Analyst', 'Finance', 40, 1900, 5700),
('EMP0019', 'Charles', 'Jackson', 'Specialist', 'Marketing', 40, 1450, 4350),
('EMP0020', 'Karen', 'Martin', 'Coordinator', 'HR', 40, 1250, 3750),
('EMP0021', 'Christopher', 'Lee', 'Developer', 'IT', 40, 1800, 5400),
('EMP0022', 'Nancy', 'Perez', 'Manager', 'Finance', 40, 2200, 7200),
('EMP0023', 'Daniel', 'Thompson', 'Analyst', 'Finance', 40, 1850, 5550),
('EMP0024', 'Betty', 'White', 'Specialist', 'HR', 40, 1350, 4050),
('EMP0025', 'Matthew', 'Harris', 'Developer', 'IT', 40, 1750, 5250),
('EMP0026', 'Margaret', 'Sanchez', 'Designer', 'IT', 38, 1600, 4800),
('EMP0027', 'Anthony', 'Clark', 'Supervisor', 'Sales', 40, 1700, 5100),
('EMP0028', 'Sandra', 'Ramirez', 'Executive', 'Marketing', 40, 2100, 6900),
('EMP0029', 'Mark', 'Lewis', 'Analyst', 'Finance', 40, 1900, 5700),
('EMP0030', 'Ashley', 'Robinson', 'Coordinator', 'Operations', 40, 1200, 3600),
('EMP0031', 'Donald', 'Young', 'Developer', 'IT', 40, 1850, 5500),
('EMP0032', 'Kimberly', 'Allen', 'Designer', 'IT', 38, 1650, 4950),
('EMP0033', 'Steven', 'King', 'Manager', 'Operations', 40, 2000, 6500),
('EMP0034', 'Donna', 'Wright', 'Specialist', 'HR', 40, 1400, 4200),
('EMP0035', 'Brian', 'Scott', 'Developer', 'IT', 40, 1800, 5400),
('EMP0036', 'Carol', 'Torres', 'Analyst', 'Finance', 40, 1950, 5850),
('EMP0037', 'Paul', 'Peterson', 'Supervisor', 'Sales', 40, 1750, 5250),
('EMP0038', 'Michelle', 'Phillips', 'Coordinator', 'Marketing', 40, 1300, 3900),
('EMP0039', 'Andrew', 'Campbell', 'Developer', 'IT', 40, 1850, 5500),
('EMP0040', 'Dorothy', 'Parker', 'Manager', 'IT', 40, 2300, 7500),
('EMP0041', 'Joshua', 'Evans', 'Developer', 'IT', 40, 1750, 5250),
('EMP0042', 'Joyce', 'Edwards', 'Designer', 'IT', 38, 1600, 4800),
('EMP0043', 'Kenneth', 'Rogers', 'Analyst', 'Finance', 40, 1900, 5700),
('EMP0044', 'Diane', 'Morgan', 'Specialist', 'Operations', 40, 1350, 4050),
('EMP0045', 'Kevin', 'Peterson', 'Supervisor', 'Sales', 40, 1650, 4950),
('EMP0046', 'Christine', 'Cooper', 'Coordinator', 'HR', 40, 1250, 3750),
('EMP0047', 'Edward', 'Reed', 'Developer', 'IT', 40, 1850, 5500),
('EMP0048', 'Catherine', 'Cook', 'Manager', 'Finance', 40, 2200, 7200),
('EMP0049', 'Ronald', 'Morgan', 'Analyst', 'Finance', 40, 1850, 5550),
('EMP0050', 'Deborah', 'Bell', 'Executive', 'Marketing', 40, 2500, 8250),
('EMP0051', 'Timothy', 'Gomez', 'Developer', 'IT', 40, 1800, 5400),
('EMP0052', 'Rachel', 'Murray', 'Designer', 'IT', 38, 1650, 4950),
('EMP0053', 'Jason', 'Freeman', 'Supervisor', 'Operations', 40, 1600, 4800),
('EMP0054', 'Cynthia', 'Wells', 'Coordinator', 'HR', 40, 1300, 3900),
('EMP0055', 'Jeffrey', 'Webb', 'Developer', 'IT', 40, 1850, 5500),
('EMP0056', 'Kathleen', 'Simpson', 'Analyst', 'Finance', 40, 1900, 5700),
('EMP0057', 'Ryan', 'Stevens', 'Specialist', 'Marketing', 40, 1450, 4350),
('EMP0058', 'Olive', 'Tucker', 'Manager', 'Sales', 40, 2300, 7500),
('EMP0059', 'Jacob', 'Porter', 'Developer', 'IT', 40, 1750, 5250),
('EMP0060', 'Eleanor', 'Hunter', 'Designer', 'IT', 38, 1600, 4800),
('EMP0061', 'Gary', 'Hicks', 'Supervisor', 'Operations', 40, 1650, 4950),
('EMP0062', 'Judith', 'Crawford', 'Coordinator', 'Marketing', 40, 1350, 4050),
('EMP0063', 'Nicholas', 'Henry', 'Developer', 'IT', 40, 1850, 5500),
('EMP0064', 'Evelyn', 'Boyd', 'Manager', 'Finance', 40, 2200, 7200),
('EMP0065', 'Eric', 'Mason', 'Analyst', 'Finance', 40, 1950, 5850),
('EMP0066', 'Joan', 'Moreno', 'Specialist', 'HR', 40, 1400, 4200),
('EMP0067', 'Jonathan', 'Kennedy', 'Developer', 'IT', 40, 1800, 5400),
('EMP0068', 'Victoria', 'Warren', 'Designer', 'IT', 38, 1650, 4950),
('EMP0069', 'Stephen', 'Dixon', 'Supervisor', 'Sales', 40, 1700, 5100),
('EMP0070', 'Anna', 'Reeves', 'Coordinator', 'Operations', 40, 1250, 3750),
('EMP0071', 'Larry', 'Burns', 'Developer', 'IT', 40, 1850, 5500),
('EMP0072', 'Judith', 'Clarke', 'Manager', 'IT', 40, 2400, 7800),
('EMP0073', 'Justin', 'Payne', 'Analyst', 'Finance', 40, 1900, 5700),
('EMP0074', 'Alice', 'Miles', 'Executive', 'Marketing', 40, 2600, 8800),
('EMP0075', 'Scott', 'Hobbs', 'Developer', 'IT', 40, 1750, 5250),
('EMP0076', 'Mildred', 'Hodges', 'Designer', 'IT', 38, 1600, 4800),
('EMP0077', 'Benjamin', 'Mullen', 'Specialist', 'Operations', 40, 1350, 4050),
('EMP0078', 'Lucille', 'Craft', 'Coordinator', 'HR', 40, 1300, 3900),
('EMP0079', 'Samuel', 'Pena', 'Developer', 'IT', 40, 1850, 5500),
('EMP0080', 'Rosie', 'Beard', 'Manager', 'Finance', 40, 2300, 7500);
