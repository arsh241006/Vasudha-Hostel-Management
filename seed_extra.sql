USE vasudha_db_final;

-- ============================================
-- 1) EXTRA STUDENTS (IGNORE DUPLICATE KEYS)
-- ============================================
INSERT IGNORE INTO users 
(rollno,fname,lname,email,password,phone,branch,year_sem,guardian,address,role) VALUES
('241210023','Aarushi','Kaur','aarushi@example.com','studentpass','9000000001','CSE','1st Year','Mrs. Kaur','City A','student'),
('241210024','Gurleen','Gill','gurleen@example.com','studentpass','9000000002','ECE','2nd Year','Mr. Gill','City B','student'),
('241210025','Simran','Bhatia','simran@example.com','studentpass','9000000003','ME','3rd Year','Mrs. Bhatia','City C','student'),
('241210026','Navya','Sharma','navya@example.com','studentpass','9000000004','EE','2nd Year','Mrs. Sharma','City D','student'),
('241210027','Harnoor','Kaur','harnoor@example.com','studentpass','9000000005','CSE','1st Year','Mrs. Kaur','City E','student'),
('241210028','Prabhjot','Gill','prabhjot@example.com','studentpass','9000000006','IT','3rd Year','Mr. Gill','City F','student');

-- ============================================
-- 2) EXTRA ROOMS (IGNORE DUPLICATES)
-- ============================================
INSERT IGNORE INTO room (RoomNo, Type, Capacity, Status) VALUES
(201,'AC',1,'Vacant'),
(202,'AC',1,'Vacant'),
(203,'Non-AC',2,'Vacant'),
(204,'Non-AC',2,'Vacant'),
(205,'AC',1,'Occupied'),
(206,'Non-AC',1,'Occupied'),
(207,'AC',1,'Vacant'),
(208,'Non-AC',2,'Vacant');

-- ============================================
-- 3) EXTRA ALLOCATIONS (ONLY FOR UNASSIGNED)
-- ============================================

INSERT IGNORE INTO allocation (RollNo,RoomNo,DateOfAllocation) VALUES
('241210025',205,CURDATE()),
('241210026',206,CURDATE()),
('241210027',207,CURDATE());

-- ============================================
-- 4) EXTRA FINES
-- ============================================
INSERT INTO fine (RollNo,Violation,Amount,Status) VALUES
('241210022','Late return after lights-out',200,'Pending'),
('241210025','Damage to property',500,'Pending'),
('241210027','Noise disturbance after 10 PM',150,'Pending');

-- ============================================
-- 5) EXTRA COMPLAINTS
-- ============================================
INSERT INTO complaint (RollNo,Description,Date,Status) VALUES
('241210022','Water cooler not working on 2nd floor',CURDATE(),'Pending'),
('241210023','Mess food quality issues',CURDATE(),'Pending'),
('241210025','Light not working in washroom',CURDATE(),'Resolved'),
('241210027','WiFi signal weak in Room 207',CURDATE(),'Pending');
