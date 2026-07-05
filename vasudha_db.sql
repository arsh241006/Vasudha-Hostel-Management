CREATE DATABASE IF NOT EXISTS vasudha_db_final;
USE vasudha_db_final;

DROP TABLE IF EXISTS users;
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  rollno VARCHAR(50) UNIQUE,
  fname VARCHAR(100),
  lname VARCHAR(100),
  email VARCHAR(150),
  password VARCHAR(255),
  phone VARCHAR(30),
  branch VARCHAR(100),
  year_sem VARCHAR(30),
  guardian VARCHAR(150),
  address TEXT,
  role ENUM('warden','student') NOT NULL DEFAULT 'student'
);

DROP TABLE IF EXISTS room;
CREATE TABLE room (
  RoomNo INT PRIMARY KEY,
  Type VARCHAR(20),
  Capacity INT,
  Status VARCHAR(20) DEFAULT 'Vacant'
);

DROP TABLE IF EXISTS allocation;
CREATE TABLE allocation (
  AllocationID INT AUTO_INCREMENT PRIMARY KEY,
  RollNo VARCHAR(50),
  RoomNo INT,
  DateOfAllocation DATE,
  FOREIGN KEY (RollNo) REFERENCES users(rollno),
  FOREIGN KEY (RoomNo) REFERENCES room(RoomNo)
);

DROP TABLE IF EXISTS messbill;
CREATE TABLE messbill (
  BillingID INT AUTO_INCREMENT PRIMARY KEY,
  RollNo VARCHAR(50),
  Amount DECIMAL(10,2),
  Month VARCHAR(20),
  Status VARCHAR(20) DEFAULT 'Pending',
  FOREIGN KEY (RollNo) REFERENCES users(rollno)
);

DROP TABLE IF EXISTS complaint;
CREATE TABLE complaint (
  ComplaintID INT AUTO_INCREMENT PRIMARY KEY,
  RollNo VARCHAR(50),
  Description TEXT,
  Date DATE,
  Status VARCHAR(20) DEFAULT 'Pending',
  FOREIGN KEY (RollNo) REFERENCES users(rollno)
);

DROP TABLE IF EXISTS fine;
CREATE TABLE fine (
  FineID INT AUTO_INCREMENT PRIMARY KEY,
  RollNo VARCHAR(50),
  Violation TEXT,
  Amount DECIMAL(10,2),
  Status VARCHAR(20) DEFAULT 'Pending',
  FOREIGN KEY (RollNo) REFERENCES users(rollno)
);

-- Rooms (AC / Non-AC)
INSERT INTO room (RoomNo, Type, Capacity, Status) VALUES
(101,'AC',1,'Occupied'),
(102,'Non-AC',2,'Vacant'),
(103,'AC',2,'Vacant'),
(201,'Non-AC',3,'Vacant'),
(202,'AC',1,'Vacant');

-- Warden + Students
INSERT INTO users (rollno,fname,lname,email,password,phone,branch,year_sem,guardian,address,role) VALUES
('W-001','Hostel','Warden','warden@example.com','wardenpass','0000000000','Admin','NA','Principal','Campus','warden'),
('241210022','Arshpreet','Kaur','arshpreet@example.com','studentpass','9876543210','CSE','2nd Year','Mrs. Kaur','Mohali','student'),
('241210023','Simran','Singh','simran@example.com','studentpass','9812345670','ECE','3rd Year','Mrs. Singh','Delhi','student'),
('241210024','Neha','Gupta','neha@example.com','studentpass','9898989898','ME','2nd Year','Mrs. Gupta','Noida','student'),
('241210025','Ishika','Sharma','ishika@example.com','studentpass','9891122334','CSE','1st Year','Mrs. Sharma','Gurgaon','student');

-- Room allocation
INSERT INTO allocation (RollNo,RoomNo,DateOfAllocation) VALUES
('241210022',101,CURDATE());

-- Mess Bill
INSERT INTO messbill (RollNo,Amount,Month,Status) VALUES
('241210022',1500,'Nov-2025','Pending'),
('241210023',1400,'Nov-2025','Paid');

-- Complaints
INSERT INTO complaint (RollNo,Description,Date,Status) VALUES
('241210023','Water leakage in bathroom',CURDATE(),'Pending'),
('241210024','Mess quality issue',CURDATE(),'Resolved');

-- Fines
INSERT INTO fine (RollNo,Violation,Amount,Status) VALUES
('241210024','Noise after hours',200,'Pending'),
('241210025','Late curfew',100,'Paid');

