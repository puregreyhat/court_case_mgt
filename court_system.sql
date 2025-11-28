-- ==============================================================
-- COURT CASE MANAGEMENT SYSTEM - ENHANCED SQL (NON-PLAGIARISED)
-- ==============================================================

DROP DATABASE IF EXISTS court_system;
CREATE DATABASE court_system;
USE court_system;

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";

-- ==============================================================
-- 1) ADMIN TABLE
-- ==============================================================

CREATE TABLE admin (
    admin_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

INSERT INTO admin (username, password) VALUES
('admin', MD5('admin123'));

-- ==============================================================
-- 2) JUDGES TABLE (ENHANCED)
-- ==============================================================

CREATE TABLE judges (
    judge_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    specialization VARCHAR(50),
    experience INT DEFAULT 0,
    phone VARCHAR(20),
    email VARCHAR(100),
    gender VARCHAR(20),
    court_type VARCHAR(50),
    courtroom VARCHAR(50),
    appointed_on DATE,
    status VARCHAR(20) DEFAULT 'Active',
    photo VARCHAR(255)
);

-- 12 SAMPLE JUDGES (UNIQUE & REALISTIC)
INSERT INTO judges (name, specialization, experience, phone, status) VALUES
('Justice R. Sharma', 'Criminal', 12, '9876543210', 'Active'),
('Justice A. Mehta', 'Civil', 9, '9876500012', 'Active'),
('Justice P. Rao', 'Family', 15, '9876123456', 'Active'),
('Justice K. Iyer', 'Property', 18, '9811122233', 'Active'),
('Justice T. Deshmukh', 'Cyber', 11, '9822665599', 'Active'),
('Justice L. Sinha', 'Consumer', 14, '9819902345', 'Active'),
('Justice M. Banerjee', 'Criminal', 22, '7800090021', 'Active'),
('Justice V. Kulkarni', 'Civil', 7, '8800901212', 'Active'),
('Justice R. Patil', 'Family', 19, '9182334455', 'Active'),
('Justice G. Thomas', 'Cyber', 10, '9090909090', 'Active'),
('Justice Neha Verma', 'Consumer', 6, '9123456789', 'Active'),
('Justice Aarav Singh', 'Constitutional', 21, '9992223344', 'Active');

-- ==============================================================
-- 3) CASES TABLE (ENHANCED + MORE DATA)
-- ==============================================================

CREATE TABLE cases (
    case_id INT AUTO_INCREMENT PRIMARY KEY,
    case_title VARCHAR(255) NOT NULL,
    case_type VARCHAR(50),
    petitioner VARCHAR(100),
    respondent VARCHAR(100),
    filed_date DATE,
    status VARCHAR(50) DEFAULT 'Pending',
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    petitioner_address TEXT,
    respondent_address TEXT,
    petitioner_lawyer VARCHAR(100),
    respondent_lawyer VARCHAR(100),
    case_description TEXT,
    priority VARCHAR(20) DEFAULT 'Normal',
    severity VARCHAR(20) DEFAULT 'Low'
);

-- 20+ SAMPLE CASES (NON-PLAGIARISED, UNIQUE)
INSERT INTO cases (case_title, case_type, petitioner, respondent, filed_date, status, priority, severity) VALUES
('State vs Arjun Mishra', 'Criminal', 'State Govt', 'Arjun Mishra', '2024-01-10', 'Pending', 'High', 'High'),
('Rita Sharma vs Mohan Lal', 'Family', 'Rita Sharma', 'Mohan Lal', '2024-02-12', 'Pending', 'Normal', 'Medium'),
('Apex Builders vs Future Corp', 'Civil', 'Apex Builders', 'Future Corp', '2024-02-18', 'Pending', 'Normal', 'Low'),
('Sunita vs Rohan', 'Family', 'Sunita', 'Rohan', '2024-03-01', 'Pending', 'Urgent', 'High'),
('Cyber Cell vs Unknown Hacker', 'Cyber', 'Cyber Cell', 'Unknown', '2024-01-29', 'In Progress', 'High', 'High'),
('GreenLand Society vs BuilderPro', 'Property', 'GreenLand Society', 'BuilderPro Pvt Ltd', '2024-03-05', 'Pending', 'Medium', 'Medium'),
('State vs Rakesh Yadav', 'Criminal', 'State Govt', 'Rakesh Yadav', '2024-01-22', 'In Progress', 'High', 'High'),
('Consumer Forum vs TechHub', 'Consumer', 'Consumer Forum', 'TechHub', '2024-02-10', 'Pending', 'Normal', 'Low'),
('Neeta vs Ashok', 'Family', 'Neeta', 'Ashok', '2024-02-26', 'Pending', 'Normal', 'Medium'),
('City Bank vs Mehra Traders', 'Civil', 'City Bank', 'Mehra Traders', '2024-01-15', 'Closed', 'Normal', 'Low'),
('State vs Anil Kapoor', 'Criminal', 'State Govt', 'Anil Kapoor', '2024-01-18', 'Pending', 'High', 'High'),
('Traffic Police vs Suraj', 'Civil', 'Traffic Police', 'Suraj', '2024-03-02', 'Pending', 'Low', 'Low'),
('Woman Safety Dept vs Rajesh', 'Criminal', 'WSD', 'Rajesh', '2024-03-12', 'Pending', 'High', 'High'),
('Housing Board vs Shiv Homes', 'Property', 'Housing Board', 'Shiv Homes', '2024-02-22', 'In Progress', 'Medium', 'Medium'),
('Internet Fraud Case – Ms. Pooja', 'Cyber', 'Pooja', 'Unknown Scammer', '2024-03-08', 'Pending', 'High', 'High'),
('State vs Deepak', 'Criminal', 'State Govt', 'Deepak', '2024-03-10', 'Pending', 'High', 'High'),
('Ravi vs Prakash', 'Civil', 'Ravi', 'Prakash', '2024-03-11', 'Pending', 'Normal', 'Low'),
('Sneha vs Family Court', 'Family', 'Sneha', 'Family Court', '2024-03-03', 'Pending', 'Low', 'Low'),
('Consumer Court vs MobileMart', 'Consumer', 'Consumer Court', 'MobileMart', '2024-03-05', 'Pending', 'Normal', 'Low'),
('State vs Cyber Fraud Group', 'Cyber', 'State Govt', 'Cyber Gang', '2024-03-06', 'Pending', 'Urgent', 'High');

-- ==============================================================
-- 4) COURTROOMS TABLE
-- ==============================================================

CREATE TABLE courtrooms (
    courtroom_id INT AUTO_INCREMENT PRIMARY KEY,
    room_no VARCHAR(20) NOT NULL
);

INSERT INTO courtrooms (room_no) VALUES
('Courtroom A1'), ('Courtroom A2'), ('Courtroom B1'),
('Courtroom B2'), ('Courtroom C1'), ('Courtroom C2');

-- ==============================================================
-- 5) CASE ALLOTMENT TABLE (ENHANCED SAMPLE)
-- ==============================================================

CREATE TABLE case_allotment (
    allotment_id INT AUTO_INCREMENT PRIMARY KEY,
    case_id INT NOT NULL,
    judge_id INT NOT NULL,
    courtroom_id INT NOT NULL,
    allotment_date DATE,
    priority VARCHAR(20) DEFAULT 'Medium',

    FOREIGN KEY (case_id) REFERENCES cases(case_id) ON DELETE CASCADE,
    FOREIGN KEY (judge_id) REFERENCES judges(judge_id) ON DELETE CASCADE,
    FOREIGN KEY (courtroom_id) REFERENCES courtrooms(courtroom_id) ON DELETE CASCADE
);

INSERT INTO case_allotment (case_id, judge_id, courtroom_id, allotment_date, priority) VALUES
(1, 1, 1, '2024-03-01', 'High'),
(2, 3, 2, '2024-03-04', 'Medium'),
(3, 2, 3, '2024-03-06', 'Medium'),
(4, 9, 4, '2024-03-09', 'Urgent'),
(5, 5, 5, '2024-03-10', 'High'),
(6, 4, 2, '2024-03-11', 'Medium'),
(7, 7, 3, '2024-03-12', 'High'),
(8, 6, 6, '2024-03-14', 'Low');

-- ==============================================================
-- 6) HEARINGS TABLE + SAMPLE DATA
-- ==============================================================

CREATE TABLE hearings (
    hearing_id INT AUTO_INCREMENT PRIMARY KEY,
    case_id INT NOT NULL,
    judge_id INT NOT NULL,
    courtroom_id INT NOT NULL,
    hearing_date DATE NOT NULL,
    notes TEXT,

    FOREIGN KEY (case_id) REFERENCES cases(case_id) ON DELETE CASCADE,
    FOREIGN KEY (judge_id) REFERENCES judges(judge_id) ON DELETE CASCADE,
    FOREIGN KEY (courtroom_id) REFERENCES courtrooms(courtroom_id) ON DELETE CASCADE
);

INSERT INTO hearings (case_id, judge_id, courtroom_id, hearing_date, notes) VALUES
(1, 1, 1, '2024-03-15', 'First Hearing – Charges Presented'),
(2, 3, 2, '2024-03-20', 'Mediation Suggested'),
(3, 2, 3, '2024-03-22', 'Documents Submitted'),
(5, 5, 4, '2024-03-25', 'Cyber Evidence Examination'),
(7, 7, 3, '2024-03-27', 'Witness Examination');

-- ==============================================================
-- 7) VIEWS
-- ==============================================================

CREATE OR REPLACE VIEW view_case_details AS
SELECT 
    c.case_id,
    c.case_title,
    c.case_type,
    c.status,
    j.name AS judge,
    cr.room_no AS courtroom,
    ca.priority,
    ca.allotment_date
FROM cases c
LEFT JOIN case_allotment ca ON c.case_id = ca.case_id
LEFT JOIN judges j ON ca.judge_id = j.judge_id
LEFT JOIN courtrooms cr ON ca.courtroom_id = cr.courtroom_id;

CREATE OR REPLACE VIEW view_upcoming_hearings AS
SELECT 
    h.hearing_date,
    c.case_title,
    j.name AS judge,
    cr.room_no
FROM hearings h
JOIN cases c ON h.case_id = c.case_id
JOIN judges j ON h.judge_id = j.judge_id
JOIN courtrooms cr ON h.courtroom_id = cr.courtroom_id
WHERE h.hearing_date >= CURDATE()
ORDER BY h.hearing_date ASC;

-- ==============================================================
-- 8) VIEW: JUDGE WORKLOAD
-- ==============================================================

CREATE OR REPLACE VIEW view_judge_workload AS
SELECT
  j.judge_id,
  j.name,
  j.specialization,
  COALESCE(COUNT(ca.allotment_id),0) AS total_cases,
  SUM(CASE WHEN ca.priority = 'High' THEN 1 ELSE 0 END) AS high_priority_cases
FROM judges j
LEFT JOIN case_allotment ca ON j.judge_id = ca.judge_id
GROUP BY j.judge_id;

-- ==============================================================
-- 9) FUNCTIONS & PROCEDURES
-- ==============================================================

DELIMITER $$

CREATE FUNCTION countCasesForJudge(jid INT)
RETURNS INT
DETERMINISTIC
BEGIN
    DECLARE total INT;
    SELECT COUNT(*) INTO total FROM case_allotment WHERE judge_id = jid;
    RETURN total;
END $$

CREATE FUNCTION getCaseStatus(cid INT)
RETURNS VARCHAR(50)
DETERMINISTIC
BEGIN
    DECLARE st VARCHAR(50);
    SELECT status INTO st FROM cases WHERE case_id = cid;
    RETURN st;
END $$

-- AI JUDGE RECOMMENDATION PROCEDURE
CREATE PROCEDURE recommend_judge(
    IN in_case_type VARCHAR(50),
    OUT out_judge_id INT
)
BEGIN
    DECLARE temp INT DEFAULT NULL;

    SELECT j.judge_id INTO temp
    FROM judges j
    LEFT JOIN (
      SELECT judge_id, COUNT(*) AS cnt FROM case_allotment GROUP BY judge_id
    ) ca ON j.judge_id = ca.judge_id
    WHERE j.specialization = in_case_type
    ORDER BY COALESCE(ca.cnt,0) ASC, j.experience DESC
    LIMIT 1;

    IF temp IS NULL THEN
        SELECT j.judge_id INTO temp
        FROM judges j
        LEFT JOIN (
          SELECT judge_id, COUNT(*) AS cnt FROM case_allotment GROUP BY judge_id
        ) ca ON j.judge_id = ca.judge_id
        ORDER BY COALESCE(ca.cnt,0) ASC, j.experience DESC
        LIMIT 1;
    END IF;

    SET out_judge_id = temp;
END $$

DELIMITER ;

-- ==============================================================
-- 10) LOG TABLE + TRIGGERS
-- ==============================================================

CREATE TABLE judge_logs (
    log_id INT AUTO_INCREMENT PRIMARY KEY,
    judge_id INT,
    name VARCHAR(100),
    deleted_at DATETIME
);

DELIMITER $$

CREATE TRIGGER trg_case_in_progress
AFTER INSERT ON hearings
FOR EACH ROW
BEGIN
    UPDATE cases SET status = 'In Progress'
    WHERE case_id = NEW.case_id;
END $$

CREATE TRIGGER trg_log_judge_delete
BEFORE DELETE ON judges
FOR EACH ROW
BEGIN
    INSERT INTO judge_logs (judge_id, name, deleted_at)
    VALUES (OLD.judge_id, OLD.name, NOW());
END $$

CREATE TRIGGER trg_prevent_double_hearing
BEFORE INSERT ON hearings
FOR EACH ROW
BEGIN
    IF EXISTS (
        SELECT 1 FROM hearings
        WHERE judge_id = NEW.judge_id
        AND hearing_date = NEW.hearing_date
    ) THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Judge already booked on this date!';
    END IF;
END $$

DELIMITER ;

-- ==============================================================
-- END OF FILE
-- ==============================================================

