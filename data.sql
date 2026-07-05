USE vasudha_db_final;

-- ============================================
-- 50 STUDENT RECORDS (rollno 241210030 .. 241210079)
-- Uses INSERT IGNORE so duplicates are skipped
-- ============================================
INSERT IGNORE INTO users (rollno,fname,lname,email,password,phone,branch,year_sem,guardian,address,role) VALUES
('241210030','Anaya','Kaur','anaya30@example.com','studentpass','9000000030','CSE','1st Year','Mrs. Kaur','Town A','student'),
('241210031','Meera','Singh','meera31@example.com','studentpass','9000000031','ECE','1st Year','Mrs. Singh','Town B','student'),
('241210032','Riya','Sharma','riya32@example.com','studentpass','9000000032','ME','1st Year','Mrs. Sharma','Town C','student'),
('241210033','Kiran','Gupta','kiran33@example.com','studentpass','9000000033','EE','2nd Year','Mr. Gupta','Town D','student'),
('241210034','Sana','Khan','sana34@example.com','studentpass','9000000034','IT','2nd Year','Mrs. Khan','Town E','student'),
('241210035','Ishita','Bhatia','ishita35@example.com','studentpass','9000000035','CSE','2nd Year','Mrs. Bhatia','Town F','student'),
('241210036','Nidhi','Verma','nidhi36@example.com','studentpass','9000000036','ECE','2nd Year','Mr. Verma','Town G','student'),
('241210037','Pooja','Reddy','pooja37@example.com','studentpass','9000000037','ME','3rd Year','Mrs. Reddy','Town H','student'),
('241210038','Tara','Joshi','tara38@example.com','studentpass','9000000038','EE','3rd Year','Mr. Joshi','Town I','student'),
('241210039','Bhavya','Patel','bhavya39@example.com','studentpass','9000000039','IT','3rd Year','Mrs. Patel','Town J','student'),
('241210040','Ritika','Kaur','ritika40@example.com','studentpass','9000000040','CSE','3rd Year','Mrs. Kaur','Town K','student'),
('241210041','Simran','Chawla','simran41@example.com','studentpass','9000000041','ECE','4th Year','Mr. Chawla','Town L','student'),
('241210042','Neha','Malhotra','neha42@example.com','studentpass','9000000042','ME','4th Year','Mrs. Malhotra','Town M','student'),
('241210043','Mahi','Singh','mahi43@example.com','studentpass','9000000043','EE','1st Year','Mr. Singh','Town N','student'),
('241210044','Divya','Kaur','divya44@example.com','studentpass','9000000044','IT','1st Year','Mrs. Kaur','Town O','student'),
('241210045','Naina','Bedi','naina45@example.com','studentpass','9000000045','CSE','2nd Year','Mrs. Bedi','Town P','student'),
('241210046','Yashika','Gill','yashika46@example.com','studentpass','9000000046','ECE','2nd Year','Mr. Gill','Town Q','student'),
('241210047','Rhea','Agarwal','rhea47@example.com','studentpass','9000000047','ME','3rd Year','Mrs. Agarwal','Town R','student'),
('241210048','Kritika','Kumar','kritika48@example.com','studentpass','9000000048','EE','3rd Year','Mr. Kumar','Town S','student'),
('241210049','Sakshi','Iyer','sakshi49@example.com','studentpass','9000000049','IT','4th Year','Mrs. Iyer','Town T','student'),
('241210050','Asha','Nair','asha50@example.com','studentpass','9000000050','CSE','1st Year','Mrs. Nair','Town U','student'),
('241210051','Sneha','Desai','sneha51@example.com','studentpass','9000000051','ECE','1st Year','Mrs. Desai','Town V','student'),
('241210052','Megha','Rao','megha52@example.com','studentpass','9000000052','ME','2nd Year','Mr. Rao','Town W','student'),
('241210053','Rachna','Bose','rachna53@example.com','studentpass','9000000053','EE','2nd Year','Mrs. Bose','Town X','student'),
('241210054','Lavanya','Das','lavanya54@example.com','studentpass','9000000054','IT','3rd Year','Mr. Das','Town Y','student'),
('241210055','Kavya','Shah','kavya55@example.com','studentpass','9000000055','CSE','3rd Year','Mrs. Shah','Town Z','student'),
('241210056','Anjali','Saxena','anjali56@example.com','studentpass','9000000056','ECE','4th Year','Mr. Saxena','Town AA','student'),
('241210057','Ritu','Reddy','ritu57@example.com','studentpass','9000000057','ME','4th Year','Mrs. Reddy','Town AB','student'),
('241210058','Pallavi','Chopra','pallavi58@example.com','studentpass','9000000058','EE','1st Year','Mr. Chopra','Town AC','student'),
('241210059','Aarti','Kaur','aarti59@example.com','studentpass','9000000059','IT','1st Year','Mrs. Kaur','Town AD','student'),
('241210060','Sonia','Verma','sonia60@example.com','studentpass','9000000060','CSE','2nd Year','Mr. Verma','Town AE','student'),
('241210061','Sonam','Gupta','sonam61@example.com','studentpass','9000000061','ECE','2nd Year','Mrs. Gupta','Town AF','student'),
('241210062','Hina','Patel','hina62@example.com','studentpass','9000000062','ME','3rd Year','Mr. Patel','Town AG','student'),
('241210063','Vandana','Singh','vandana63@example.com','studentpass','9000000063','EE','3rd Year','Mrs. Singh','Town AH','student'),
('241210064','Urmi','Basu','urmi64@example.com','studentpass','9000000064','IT','4th Year','Mr. Basu','Town AI','student'),
('241210065','Trisha','Roy','trisha65@example.com','studentpass','9000000065','CSE','1st Year','Mrs. Roy','Town AJ','student'),
('241210066','Bina','Khan','bina66@example.com','studentpass','9000000066','ECE','1st Year','Mr. Khan','Town AK','student'),
('241210067','Ritika','Nambiar','ritika67@example.com','studentpass','9000000067','ME','2nd Year','Mrs. Nambiar','Town AL','student'),
('241210068','Parul','Sharma','parul68@example.com','studentpass','9000000068','EE','2nd Year','Mr. Sharma','Town AM','student'),
('241210069','Gauri','Menon','gauri69@example.com','studentpass','9000000069','IT','3rd Year','Mrs. Menon','Town AN','student'),
('241210070','Divya',' Kapoor','divya70@example.com','studentpass','9000000070','CSE','3rd Year','Mr. Kapoor','Town AO','student'),
('241210071','Rupal','Mehta','rupal71@example.com','studentpass','9000000071','ECE','4th Year','Mrs. Mehta','Town AP','student'),
('241210072','Farah','Ali','farah72@example.com','studentpass','9000000072','ME','4th Year','Mr. Ali','Town AQ','student'),
('241210073','Mansi','Tiwari','mansi73@example.com','studentpass','9000000073','EE','1st Year','Mrs. Tiwari','Town AR','student'),
('241210074','Ayesha','Khan','ayesha74@example.com','studentpass','9000000074','IT','1st Year','Mr. Khan','Town AS','student'),
('241210075','Reena','Shah','reena75@example.com','studentpass','9000000075','CSE','2nd Year','Mrs. Shah','Town AT','student'),
('241210076','Kosha','Bajaj','kosha76@example.com','studentpass','9000000076','ECE','2nd Year','Mr. Bajaj','Town AU','student'),
('241210077','Nitu','Gupta','nitu77@example.com','studentpass','9000000077','ME','3rd Year','Mrs. Gupta','Town AV','student'),
('241210078','Ira','Chand','ira78@example.com','studentpass','9000000078','EE','3rd Year','Mr. Chand','Town AW','student'),
('241210079','Tanya','Sinha','tanya79@example.com','studentpass','9000000079','IT','4th Year','Mrs. Sinha','Town AX','student');

-- ============================================
-- 20 ROOMS (201..220) - IGNORE DUPLICATES
-- ============================================
INSERT IGNORE INTO room (RoomNo, Type, Capacity, Status) VALUES
(201,'AC',1,'Vacant'),
(202,'AC',1,'Vacant'),
(203,'Non-AC',2,'Vacant'),
(204,'Non-AC',2,'Vacant'),
(205,'AC',1,'Vacant'),
(206,'Non-AC',1,'Vacant'),
(207,'AC',1,'Vacant'),
(208,'Non-AC',2,'Vacant'),
(209,'AC',2,'Vacant'),
(210,'Non-AC',2,'Vacant'),
(211,'AC',1,'Vacant'),
(212,'Non-AC',2,'Vacant'),
(213,'AC',1,'Vacant'),
(214,'Non-AC',1,'Vacant'),
(215,'AC',2,'Vacant'),
(216,'Non-AC',2,'Vacant'),
(217,'AC',1,'Vacant'),
(218,'Non-AC',2,'Vacant'),
(219,'AC',1,'Vacant'),
(220,'Non-AC',2,'Vacant');

-- ============================================
-- ALLOCATE first 20 students to rooms 201..220 (INSERT IGNORE)
-- ============================================
INSERT IGNORE INTO allocation (RollNo,RoomNo,DateOfAllocation) VALUES
('241210030',201,CURDATE()),
('241210031',202,CURDATE()),
('241210032',203,CURDATE()),
('241210033',204,CURDATE()),
('241210034',205,CURDATE()),
('241210035',206,CURDATE()),
('241210036',207,CURDATE()),
('241210037',208,CURDATE()),
('241210038',209,CURDATE()),
('241210039',210,CURDATE()),
('241210040',211,CURDATE()),
('241210041',212,CURDATE()),
('241210042',213,CURDATE()),
('241210043',214,CURDATE()),
('241210044',215,CURDATE()),
('241210045',216,CURDATE()),
('241210046',217,CURDATE()),
('241210047',218,CURDATE()),
('241210048',219,CURDATE()),
('241210049',220,CURDATE());

-- Mark allocated rooms as Occupied (only update those that are still Vacant)
UPDATE room r
JOIN allocation a ON r.RoomNo = a.RoomNo
SET r.Status = 'Occupied'
WHERE r.Status <> 'Occupied';

-- ============================================
-- SOME FINES (if table exists with columns: RollNo,Violation,Amount,Status)
-- ============================================
INSERT INTO fine (RollNo,Violation,Amount,Status) VALUES
('241210030','Late return after lights-out',150,'Pending'),
('241210035','Noise after curfew',200,'Pending'),
('241210042','Damage to common property',500,'Pending'),
('241210050','Unauthorized guest',300,'Pending'),
('241210057','Smoking in premises',400,'Pending'),
('241210065','Leaving corridor dirty',100,'Pending'),
('241210072','Breach of rules',250,'Pending'),
('241210079','Late library book return',50,'Pending');

-- ============================================
-- SOME COMPLAINTS
-- (columns: RollNo,Description,Date,Status)
-- ============================================
INSERT INTO complaint (RollNo,Description,Date,Status) VALUES
('241210031','Mess food quality poor',CURDATE(),'Pending'),
('241210033','Water tap leaking in washroom',CURDATE(),'Pending'),
('241210036','Room light flickering',CURDATE(),'Pending'),
('241210039','No hot water in morning',CURDATE(),'Pending'),
('241210046','Pest issue in corridor',CURDATE(),'Pending'),
('241210054','WiFi speed slow in evenings',CURDATE(),'Pending'),
('241210068','Lift not working properly',CURDATE(),'Pending'),
('241210075','Food served cold',CURDATE(),'Pending');
