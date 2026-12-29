-- Online Job Portal System - Cloudflare D1 (SQLite) Schema & Seed Data
-- Note: No BEGIN TRANSACTION / COMMIT statements (managed by Cloudflare D1).

PRAGMA foreign_keys = ON;

CREATE TABLE IF NOT EXISTS tblcategory (
  CATEGORYID INTEGER PRIMARY KEY AUTOINCREMENT,
  CATEGORY TEXT NOT NULL UNIQUE
);

CREATE TABLE IF NOT EXISTS tblcompany (
  COMPANYID INTEGER PRIMARY KEY AUTOINCREMENT,
  COMPANYNAME TEXT NOT NULL,
  COMPANYADDRESS TEXT NOT NULL DEFAULT '',
  COMPANYCONTACTNO TEXT NOT NULL DEFAULT '',
  COMPANYSTATUS TEXT NOT NULL DEFAULT 'Active' CHECK (COMPANYSTATUS IN ('Active', 'Inactive')),
  COMPANYMISSION TEXT NOT NULL DEFAULT ''
);

CREATE TABLE IF NOT EXISTS tbljob (
  JOBID INTEGER PRIMARY KEY AUTOINCREMENT,
  COMPANYID INTEGER NOT NULL,
  CATEGORY TEXT NOT NULL,
  OCCUPATIONTITLE TEXT NOT NULL,
  REQ_NO_EMPLOYEES INTEGER NOT NULL DEFAULT 1 CHECK (REQ_NO_EMPLOYEES >= 1),
  SALARIES REAL NOT NULL DEFAULT 0 CHECK (SALARIES >= 0),
  DURATION_EMPLOYEMENT TEXT NOT NULL DEFAULT '',
  QUALIFICATION_WORKEXPERIENCE TEXT NOT NULL DEFAULT '',
  JOBDESCRIPTION TEXT NOT NULL DEFAULT '',
  PREFEREDSEX TEXT NOT NULL DEFAULT 'Male/Female' CHECK (PREFEREDSEX IN ('Male', 'Female', 'Male/Female')),
  SECTOR_VACANCY TEXT NOT NULL DEFAULT '',
  JOBSTATUS TEXT NOT NULL DEFAULT 'Open' CHECK (JOBSTATUS IN ('Open', 'Closed', 'Draft', '')),
  DATEPOSTED TEXT NOT NULL DEFAULT (datetime('now')),
  FOREIGN KEY (COMPANYID) REFERENCES tblcompany(COMPANYID) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS tblapplicants (
  APPLICANTID INTEGER PRIMARY KEY AUTOINCREMENT,
  FNAME TEXT NOT NULL,
  LNAME TEXT NOT NULL,
  MNAME TEXT NOT NULL DEFAULT '',
  ADDRESS TEXT NOT NULL DEFAULT '',
  SEX TEXT NOT NULL DEFAULT 'Male' CHECK (SEX IN ('Male', 'Female', 'Other')),
  CIVILSTATUS TEXT NOT NULL DEFAULT 'Single',
  BIRTHDATE TEXT NOT NULL,
  BIRTHPLACE TEXT NOT NULL DEFAULT '',
  AGE INTEGER NOT NULL CHECK (AGE >= 18),
  USERNAME TEXT NOT NULL UNIQUE,
  PASS TEXT NOT NULL,
  EMAILADDRESS TEXT NOT NULL,
  CONTACTNO TEXT NOT NULL DEFAULT '',
  DEGREE TEXT NOT NULL DEFAULT '',
  APPLICANTPHOTO TEXT NOT NULL DEFAULT '',
  NATIONALID TEXT NOT NULL DEFAULT '',
  CREATED_AT TEXT NOT NULL DEFAULT (datetime('now'))
);

CREATE TABLE IF NOT EXISTS tblattachmentfile (
  FILEID INTEGER PRIMARY KEY AUTOINCREMENT,
  JOBID INTEGER NOT NULL,
  FILE_NAME TEXT NOT NULL,
  FILE_LOCATION TEXT NOT NULL,
  USERATTACHMENTID INTEGER NOT NULL,
  FOREIGN KEY (JOBID) REFERENCES tbljob(JOBID) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS tbljobregistration (
  REGISTRATIONID INTEGER PRIMARY KEY AUTOINCREMENT,
  COMPANYID INTEGER NOT NULL,
  JOBID INTEGER NOT NULL,
  APPLICANTID INTEGER NOT NULL,
  APPLICANT TEXT NOT NULL,
  REGISTRATIONDATE TEXT NOT NULL DEFAULT (date('now')),
  REMARKS TEXT NOT NULL DEFAULT 'Pending',
  FILEID INTEGER NOT NULL DEFAULT 0,
  PENDINGAPPLICATION INTEGER NOT NULL DEFAULT 1 CHECK (PENDINGAPPLICATION IN (0, 1)),
  HVIEW INTEGER NOT NULL DEFAULT 0 CHECK (HVIEW IN (0, 1)),
  DATETIMEAPPROVED TEXT NOT NULL DEFAULT (datetime('now')),
  FOREIGN KEY (COMPANYID) REFERENCES tblcompany(COMPANYID) ON DELETE CASCADE,
  FOREIGN KEY (JOBID) REFERENCES tbljob(JOBID) ON DELETE CASCADE,
  FOREIGN KEY (APPLICANTID) REFERENCES tblapplicants(APPLICANTID) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS tblfeedback (
  FEEDBACKID INTEGER PRIMARY KEY AUTOINCREMENT,
  APPLICANTID INTEGER NOT NULL,
  REGISTRATIONID INTEGER NOT NULL,
  FEEDBACK TEXT NOT NULL,
  CREATED_AT TEXT NOT NULL DEFAULT (datetime('now')),
  FOREIGN KEY (APPLICANTID) REFERENCES tblapplicants(APPLICANTID) ON DELETE CASCADE,
  FOREIGN KEY (REGISTRATIONID) REFERENCES tbljobregistration(REGISTRATIONID) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS tblemployees (
  INCID INTEGER PRIMARY KEY AUTOINCREMENT,
  EMPLOYEEID TEXT NOT NULL UNIQUE,
  FNAME TEXT NOT NULL,
  LNAME TEXT NOT NULL,
  MNAME TEXT NOT NULL DEFAULT '',
  ADDRESS TEXT NOT NULL DEFAULT '',
  BIRTHDATE TEXT NOT NULL,
  BIRTHPLACE TEXT NOT NULL DEFAULT '',
  AGE INTEGER NOT NULL CHECK (AGE >= 18),
  SEX TEXT NOT NULL DEFAULT 'Male' CHECK (SEX IN ('Male', 'Female', 'Other')),
  CIVILSTATUS TEXT NOT NULL DEFAULT 'Single',
  TELNO TEXT NOT NULL DEFAULT '',
  EMP_EMAILADDRESS TEXT NOT NULL DEFAULT '',
  CELLNO TEXT NOT NULL DEFAULT '',
  POSITION TEXT NOT NULL DEFAULT '',
  WORKSTATS TEXT NOT NULL DEFAULT 'Regular',
  EMPPHOTO TEXT NOT NULL DEFAULT '',
  EMPUSERNAME TEXT NOT NULL,
  EMPPASSWORD TEXT NOT NULL,
  DATEHIRED TEXT NOT NULL,
  COMPANYID INTEGER NOT NULL,
  FOREIGN KEY (COMPANYID) REFERENCES tblcompany(COMPANYID) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS tblusers (
  USERID TEXT PRIMARY KEY,
  FULLNAME TEXT NOT NULL,
  USERNAME TEXT NOT NULL UNIQUE,
  PASS TEXT NOT NULL,
  ROLE TEXT NOT NULL CHECK (ROLE IN ('Administrator', 'Staff', 'Employee')),
  PICLOCATION TEXT NOT NULL DEFAULT ''
);

CREATE TABLE IF NOT EXISTS tblautonumbers (
  AUTOID INTEGER PRIMARY KEY AUTOINCREMENT,
  AUTOSTART TEXT NOT NULL,
  AUTOEND INTEGER NOT NULL DEFAULT 1,
  AUTOINC INTEGER NOT NULL DEFAULT 1,
  AUTOKEY TEXT NOT NULL UNIQUE
);

CREATE TABLE IF NOT EXISTS tblcontactmessages (
  MESSAGEID INTEGER PRIMARY KEY AUTOINCREMENT,
  SENDER_NAME TEXT NOT NULL,
  SENDER_EMAIL TEXT NOT NULL,
  SUBJECT TEXT NOT NULL,
  MESSAGE TEXT NOT NULL,
  CREATED_AT TEXT NOT NULL DEFAULT (datetime('now'))
);

CREATE TABLE IF NOT EXISTS tblnewsletter (
  SUBID INTEGER PRIMARY KEY AUTOINCREMENT,
  EMAIL TEXT NOT NULL UNIQUE,
  CREATED_AT TEXT NOT NULL DEFAULT (datetime('now'))
);

-- Indexes for frequent filters & joins
CREATE INDEX IF NOT EXISTS idx_tbljob_company ON tbljob(COMPANYID);
CREATE INDEX IF NOT EXISTS idx_tbljob_category ON tbljob(CATEGORY);
CREATE INDEX IF NOT EXISTS idx_tbljob_dateposted ON tbljob(DATEPOSTED);
CREATE INDEX IF NOT EXISTS idx_tbljobreg_applicant ON tbljobregistration(APPLICANTID);
CREATE INDEX IF NOT EXISTS idx_tbljobreg_job ON tbljobregistration(JOBID);
CREATE INDEX IF NOT EXISTS idx_tbljobreg_pending ON tbljobregistration(PENDINGAPPLICATION, HVIEW);
CREATE INDEX IF NOT EXISTS idx_tblfeedback_reg ON tblfeedback(REGISTRATIONID);
CREATE INDEX IF NOT EXISTS idx_tblemployees_company ON tblemployees(COMPANYID);

-- Seed Autonumbers
INSERT OR IGNORE INTO tblautonumbers (AUTOID, AUTOSTART, AUTOEND, AUTOINC, AUTOKEY) VALUES
(1, '02983', 10, 1, 'userid'),
(2, '2026', 102, 1, 'employeeid'),
(3, '2026', 104, 1, 'APPLICANT'),
(4, '2026', 102, 1, 'FILEID');

-- Seed Categories
INSERT OR IGNORE INTO tblcategory (CATEGORYID, CATEGORY) VALUES
(1, 'Technology'),
(2, 'Software Engineering'),
(3, 'Design & UI/UX'),
(4, 'Finance & Accounting'),
(5, 'Sales & Marketing'),
(6, 'Human Resources'),
(7, 'Operations & Management'),
(8, 'Customer Support'),
(9, 'Digital Marketing'),
(10, 'Civil Engineering');

-- Seed Companies
INSERT OR IGNORE INTO tblcompany (COMPANYID, COMPANYNAME, COMPANYADDRESS, COMPANYCONTACTNO, COMPANYSTATUS, COMPANYMISSION) VALUES
(1, 'Apex Cloud Systems', 'Bengaluru Tech Park, Bengaluru, India', '+91-80-4100-2200', 'Active', 'Building resilient cloud infrastructure and developer platforms.'),
(2, 'FinEdge Analytics', 'Bandra Kurla Complex, Mumbai, India', '+91-22-6120-8840', 'Active', 'Empowering modern enterprises with real-time financial intelligence.'),
(3, 'PixelCraft Studios', 'CyberHub Tower B, Gurugram, India', '+91-124-455-9100', 'Active', 'Designing intuitive digital products people love to use.'),
(4, 'NovaHealth Digital', 'HITEC City, Hyderabad, India', '+91-40-2311-7700', 'Active', 'Connecting patients and clinicians with accessible healthcare software.'),
(5, 'GreenGrid Energy', 'Magarpatta Cybercity, Pune, India', '+91-20-6680-3300', 'Active', 'Accelerating clean-energy operations with smart telemetry.');

-- Seed Job Vacancies (Current / Future 2026-2027 dates)
INSERT OR IGNORE INTO tbljob (JOBID, COMPANYID, CATEGORY, OCCUPATIONTITLE, REQ_NO_EMPLOYEES, SALARIES, DURATION_EMPLOYEMENT, QUALIFICATION_WORKEXPERIENCE, JOBDESCRIPTION, PREFEREDSEX, SECTOR_VACANCY, JOBSTATUS, DATEPOSTED) VALUES
(1, 1, 'Software Engineering', 'Senior Full-Stack PHP & Cloud Developer', 3, 95000, 'Full Time (Permanent)', '3+ years with PHP 8, SQLite/SQL, REST APIs, and Docker deployments.', 'Build and scale backend services, optimize database queries, and collaborate on cloud deployments.', 'Male/Female', 'Information Technology', 'Open', '2026-12-20 09:30:00'),
(2, 2, 'Finance & Accounting', 'Financial Data Analyst', 2, 72000, 'Full Time (Permanent)', 'Bachelor degree in Finance or Commerce with 2+ years in SQL & reporting.', 'Analyze financial datasets, automate weekly executive reports, and support audit readiness.', 'Male/Female', 'Banking & Finance', 'Open', '2026-12-22 11:00:00'),
(3, 3, 'Design & UI/UX', 'Product UI/UX Designer', 2, 68000, 'Full Time (Hybrid)', '2+ years designing responsive web applications with Figma and design systems.', 'Create wireframes, interactive prototypes, and accessible UI components for web portals.', 'Male/Female', 'Design & Media', 'Open', '2026-12-24 14:15:00'),
(4, 4, 'Technology', 'DevOps & Site Reliability Engineer', 1, 110000, 'Full Time (Remote)', '4+ years with Docker, Linux, CI/CD pipelines, and cloud observability.', 'Manage containerized deployments, automate health checks, and maintain high availability.', 'Male/Female', 'Healthcare Technology', 'Open', '2026-12-26 10:00:00'),
(5, 5, 'Digital Marketing', 'Growth & Digital Marketing Specialist', 2, 54000, 'Contract (12 Months - Extensible)', '2+ years managing SEO, performance campaigns, and analytics funnels.', 'Lead multi-channel acquisition campaigns, landing page optimization, and conversion tracking.', 'Male/Female', 'CleanTech & Marketing', 'Open', '2026-12-28 16:45:00'),
(6, 1, 'Human Resources', 'Technical Talent Acquisition Partner', 1, 60000, 'Full Time (On-site)', '2+ years handling technical screening, ATS workflows, and candidate experience.', 'Partner with engineering managers to source, screen, and onboard top technical talent.', 'Male/Female', 'Human Resources', 'Open', '2026-12-29 09:00:00');

-- Seed Admin & Staff Users (bcrypt hashes)
-- admin / Admin@1234
-- staff / Staff@1234
-- employee1 / Employee@1234
INSERT OR IGNORE INTO tblusers (USERID, FULLNAME, USERNAME, PASS, ROLE, PICLOCATION) VALUES
('00018', 'Portal Administrator', 'admin', '$2y$10$fLsTzYK4/5HKrfr6f2DBLerVokj2449MXYU.uvJYKWN6UOnT8QGQ.', 'Administrator', 'photos/077db70b-ab84-46c4-bbaa-a5dd6b7332a4_200x200.png'),
('00019', 'HR Coordinator', 'staff', '$2y$10$OFQsNGw6boPwwuCLH59giubJIcS.QdX2Ot6TYzWHKmk7oAk0KQCya', 'Staff', 'photos/077db70b-ab84-46c4-bbaa-a5dd6b7332a4_200x200.png'),
('2026101', 'Aarav Sharma', 'employee1', '$2y$10$I2EkhAkiZrxXrE1ND2aBnOe7hgFockpXUF9RmMIla/0R8dQY5fqJ.', 'Employee', '');

-- Seed Employees
INSERT OR IGNORE INTO tblemployees (INCID, EMPLOYEEID, FNAME, LNAME, MNAME, ADDRESS, BIRTHDATE, BIRTHPLACE, AGE, SEX, CIVILSTATUS, TELNO, EMP_EMAILADDRESS, CELLNO, POSITION, WORKSTATS, EMPPHOTO, EMPUSERNAME, EMPPASSWORD, DATEHIRED, COMPANYID) VALUES
(1, '2026101', 'Aarav', 'Sharma', 'Kumar', 'Indiranagar, Bengaluru', '1997-04-15', 'Jaipur', 29, 'Male', 'Single', '+91-98110-12345', 'aarav.sharma@apexcloud.example', '+91-98110-12345', 'HR Operations Lead', 'Regular', '', 'employee1', '$2y$10$I2EkhAkiZrxXrE1ND2aBnOe7hgFockpXUF9RmMIla/0R8dQY5fqJ.', '2026-06-15', 1);

-- Seed Applicants (applicant1 / Applicant@1234)
INSERT OR IGNORE INTO tblapplicants (APPLICANTID, FNAME, LNAME, MNAME, ADDRESS, SEX, CIVILSTATUS, BIRTHDATE, BIRTHPLACE, AGE, USERNAME, PASS, EMAILADDRESS, CONTACTNO, DEGREE, APPLICANTPHOTO, NATIONALID, CREATED_AT) VALUES
(2026101, 'Priya', 'Verma', 'Singh', 'Koramangala 4th Block, Bengaluru', 'Female', 'Single', '1999-08-22', 'Lucknow', 27, 'applicant1', '$2y$10$/DacOkfo83pFFHv5wLJ55uDiuDhJn/YaFh5yIgpxJ3w.nuCRMxBee', 'priya.verma@example.com', '+91-98201-54321', 'B.Tech in Computer Science', 'photos/077db70b-ab84-46c4-bbaa-a5dd6b7332a4_200x200.png', '', '2026-12-18 10:00:00'),
(2026102, 'Rohan', 'Mehta', 'Raj', 'Andheri West, Mumbai', 'Male', 'Married', '1996-02-10', 'Pune', 30, 'rohan.mehta', '$2y$10$/DacOkfo83pFFHv5wLJ55uDiuDhJn/YaFh5yIgpxJ3w.nuCRMxBee', 'rohan.mehta@example.com', '+91-98330-67890', 'MBA in Finance', 'photos/077db70b-ab84-46c4-bbaa-a5dd6b7332a4_200x200.png', '', '2026-12-21 12:30:00');

-- Seed Sample Attachment & Job Application
INSERT OR IGNORE INTO tblattachmentfile (FILEID, JOBID, FILE_NAME, FILE_LOCATION, USERATTACHMENTID) VALUES
(2026101, 1, 'Resume', 'photos/077db70b-ab84-46c4-bbaa-a5dd6b7332a4_200x200.png', 2026101);

INSERT OR IGNORE INTO tbljobregistration (REGISTRATIONID, COMPANYID, JOBID, APPLICANTID, APPLICANT, REGISTRATIONDATE, REMARKS, FILEID, PENDINGAPPLICATION, HVIEW, DATETIMEAPPROVED) VALUES
(1, 1, 1, 2026101, 'Priya Verma', '2026-12-27', 'Shortlisted for Technical Interview on 2027-01-05 at 11:00 AM IST.', 2026101, 0, 0, '2026-12-28 15:00:00');

INSERT OR IGNORE INTO tblfeedback (FEEDBACKID, APPLICANTID, REGISTRATIONID, FEEDBACK, CREATED_AT) VALUES
(1, 2026101, 1, 'Shortlisted for Technical Interview on 2027-01-05 at 11:00 AM IST.', '2026-12-28 15:00:00');
