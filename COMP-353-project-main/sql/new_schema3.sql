




DROP TABLE IF EXISTS DOWNLOADS;
DROP TABLE IF EXISTS COMMENTS;
DROP TABLE IF EXISTS PLAGIARISM;
DROP TABLE IF EXISTS PlagiarismStatus;
DROP TABLE IF EXISTS ALLOCATION;
DROP TABLE IF EXISTS DONATION;
DROP TABLE IF EXISTS CHARITY;
DROP TABLE IF EXISTS REPORTS;
DROP TABLE IF EXISTS COMMITTEE_MEMBERS;
DROP TABLE IF EXISTS BookStats;
DROP TABLE IF EXISTS AUTHOR_BOOK;
DROP TABLE IF EXISTS BOOK;
DROP TABLE IF EXISTS AUTHOR;
DROP TABLE IF EXISTS COMMITTEE;
DROP TABLE IF EXISTS MEMBERS;
DROP TABLE IF EXISTS ADDRESS_COUNTRY;

-- Now your CREATE TABLE statements as you wrote them...






-- ===========================
-- ADDRESS MUST COME FIRST
-- ===========================
CREATE TABLE ADDRESS_COUNTRY (
    addressID INT AUTO_INCREMENT PRIMARY KEY,
    address VARCHAR(255),
    countryCode VARCHAR(10)
);


-- ===========================
-- MEMBERS
-- ===========================
CREATE TABLE MEMBERS (
    member_ID INT AUTO_INCREMENT PRIMARY KEY,
    firstName VARCHAR(50),
    lastName VARCHAR(50),
    email VARCHAR(50) UNIQUE ,
    phone_NO VARCHAR(15)  UNIQUE,

    birthdate DATE,
    addressID INT,
    m_password VARCHAR(255) NOT NULL,
    role      VARCHAR(20),
    FOREIGN KEY (addressID) REFERENCES ADDRESS_COUNTRY(addressID)

);

-- ===========================
-- COMMITTEE
-- ===========================


CREATE TABLE COMMITTEE (
committee_name VARCHAR(50) PRIMARY KEY,
Leader_ID INT NULL,
description TEXT,
date_established DATE,

FOREIGN KEY (Leader_ID) REFERENCES MEMBERS(member_ID) ON DELETE SET NULL
);

-- ===========================
-- AUTHOR
-- ===========================

CREATE TABLE AUTHOR (
ORCID VARCHAR(19) PRIMARY KEY,
url VARCHAR(50),
linkedIn VARCHAR(50),
member_ID INT NOT NULL,

FOREIGN KEY (member_ID) REFERENCES MEMBERS(member_ID) ON DELETE CASCADE
);


-- ===========================
-- BOOK
-- ===========================

CREATE TABLE BOOK (
    book_ID INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200),
    genre VARCHAR(50),
    pages INT,
    editor VARCHAR(100),
    release_date DATE,
    file_data LONGBLOB NULL,
    file_type VARCHAR(50) NULL,
    file_name VARCHAR(255) NULL
);

-- ===========================
-- AUTHOR_BOOK
-- ===========================

CREATE TABLE AUTHOR_BOOK(
ORCID VARCHAR(19) NOT NULL,
book_ID INT NOT NULL,
PRIMARY KEY (ORCID, book_ID),
FOREIGN KEY (ORCID) REFERENCES AUTHOR(ORCID) ON DELETE CASCADE,
FOREIGN KEY (book_ID) REFERENCES BOOK(book_ID) ON DELETE CASCADE
);

-- ===========================
-- BOOKStats
-- ===========================



CREATE TABLE BookStats (
    book_ID INT PRIMARY KEY,
    number_of_downloads INT DEFAULT 0,
    review_score DECIMAL(3,1) CHECK (review_score >= 0.0 AND review_score <= 10.0),
    size_mb DECIMAL(6,2) CHECK (size_mb >= 0),

    FOREIGN KEY (book_ID) REFERENCES BOOK(book_ID) ON DELETE CASCADE
);


-- ===========================
-- COMMITTEE MEMBERS
-- ===========================
CREATE TABLE COMMITTEE_MEMBERS (
    committee_name VARCHAR(50) ,
    member_ID INT,
    role VARCHAR(50),
    date_joined DATE,
    
    PRIMARY KEY(committee_name, member_ID),
    FOREIGN KEY (committee_name) REFERENCES COMMITTEE(committee_name) ON DELETE CASCADE,
    FOREIGN KEY (member_ID) REFERENCES MEMBERS(member_ID) ON DELETE CASCADE
);


-- ===========================
-- REPORTS
-- ===========================

CREATE TABLE REPORTS (
    report_ID INT PRIMARY KEY AUTO_INCREMENT,
    member_ID INT NOT NULL,
    committee_name VARCHAR(50) NOT NULL,
    report_date DATE,
    description TEXT,
    FOREIGN KEY (member_ID) REFERENCES MEMBERS(member_ID) ON DELETE CASCADE,
    FOREIGN KEY (committee_name) REFERENCES COMMITTEE(committee_name) ON DELETE CASCADE
);

-- ===========================
-- CHARITY
-- ===========================
CREATE TABLE CHARITY (
charityID INT PRIMARY KEY AUTO_INCREMENT,
charity_name VARCHAR(100) NOT NULL UNIQUE,
url VARCHAR(100),
date_established DATE,
mission TEXT,
status VARCHAR(20)
);

-- ===========================
-- DONATION
-- ===========================
CREATE TABLE DONATION (
    donationID INT AUTO_INCREMENT PRIMARY KEY,
    amount DECIMAL(10,2),
    member_ID INT,
    book_ID INT,
    donationDate DATE,
    paymentMethod VARCHAR(50),
    currency VARCHAR(10),
    FOREIGN KEY (member_ID) REFERENCES MEMBERS(member_ID) ON DELETE CASCADE,
    FOREIGN KEY (book_ID) REFERENCES BOOK(book_ID) ON DELETE SET NULL
);

-- ===========================
-- ALLOCATION
-- ===========================
CREATE TABLE ALLOCATION (
    allocationID INT AUTO_INCREMENT PRIMARY KEY,
    donationID INT NOT NULL,
    authorORCID VARCHAR(19) NULL,
    charityID INT NULL,
    percentage INT NOT NULL CHECK (percentage BETWEEN 1 AND 100),
    FOREIGN KEY (donationID) REFERENCES DONATION(donationID) ON DELETE CASCADE,
    FOREIGN KEY (authorORCID) REFERENCES AUTHOR(ORCID) ON DELETE CASCADE,
    FOREIGN KEY (charityID) REFERENCES CHARITY(charityID) ON DELETE CASCADE
);





CREATE TABLE PlagiarismStatus (
    status VARCHAR(20) PRIMARY KEY
);
INSERT INTO PlagiarismStatus VALUES ('pending'), ('approved'), ('rejected');


-- ===========================
-- PLAGIARISM REPORTS
-- ===========================
CREATE TABLE PLAGIARISM (
    plagiarismID INT AUTO_INCREMENT PRIMARY KEY,
    book_ID INT NOT NULL,
    committee_name VARCHAR(50) NOT NULL,
    reportedBy INT,
    report_date DATE,
    status VARCHAR(20) DEFAULT 'pending',
    description TEXT,
    FOREIGN KEY (book_ID) REFERENCES BOOK(book_ID) ON DELETE CASCADE,
    FOREIGN KEY (committee_name) REFERENCES COMMITTEE(committee_name) ON DELETE CASCADE,
    FOREIGN KEY (reportedBy) REFERENCES MEMBERS(member_ID) ON DELETE SET NULL,
    
    FOREIGN KEY (status) REFERENCES PlagiarismStatus(status)

);





-- ===========================
-- COMMENTS
-- ===========================
CREATE TABLE COMMENTS (
    comment_ID INT AUTO_INCREMENT PRIMARY KEY,
    member_ID INT,
    book_ID INT,
    comment TEXT,
    comment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (member_ID) REFERENCES MEMBERS(member_ID) ON DELETE CASCADE,
    FOREIGN KEY (book_ID) REFERENCES BOOK(book_ID) ON DELETE CASCADE
);

-- ===========================
-- DOWNLOADS
-- ===========================
CREATE TABLE DOWNLOADS (
    downloadID INT AUTO_INCREMENT PRIMARY KEY,
    member_ID INT NOT NULL,
    book_ID INT NOT NULL,
    download_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (member_ID) REFERENCES MEMBERS(member_ID) ON DELETE CASCADE,
    FOREIGN KEY (book_ID) REFERENCES BOOK(book_ID) ON DELETE CASCADE
);
CREATE TABLE AUTHOR_REQUESTS (
    id INT PRIMARY KEY AUTO_INCREMENT,
    member_ID INT NOT NULL,
    url VARCHAR(50) NOT NULL,
    linkedIn VARCHAR(50) NOT NULL,
    message TEXT NOT NULL,
    status ENUM('pending','approved','rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (member_ID) REFERENCES MEMBERS(member_ID)
);

DELIMITER //

CREATE TRIGGER enforce_download_limits BEFORE INSERT ON DOWNLOADS
FOR EACH ROW
BEGIN
    DECLARE recent_donations INT;
    DECLARE recent_downloads INT;

    -- Check if user donated in the last year
    SELECT COUNT(*) INTO recent_donations
    FROM DONATION
    WHERE member_ID = NEW.member_ID
      AND donationDate >= DATE_SUB(CURDATE(), INTERVAL 1 YEAR);

    IF recent_donations > 0 THEN
        -- If donated, user can download once per day
        SELECT COUNT(*) INTO recent_downloads
        FROM DOWNLOADS
        WHERE member_ID = NEW.member_ID
          AND DATE(download_date) = CURDATE();

        IF recent_downloads >= 1 THEN
            SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Download limit reached: 1 per day for donors';
        END IF;
    ELSE
        -- Otherwise, user can download once per 7 days
        SELECT COUNT(*) INTO recent_downloads
        FROM DOWNLOADS
        WHERE member_ID = NEW.member_ID
          AND download_date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY);

        IF recent_downloads >= 1 THEN
            SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Download limit reached: 1 per 7 days';
        END IF;
    END IF;
END//

DELIMITER ;


DELIMITER //

CREATE TRIGGER update_bookstats_after_download AFTER INSERT ON DOWNLOADS
FOR EACH ROW
BEGIN
    UPDATE BookStats
    SET number_of_downloads = number_of_downloads + 1
    WHERE book_ID = NEW.book_ID;
END//

DELIMITER ;
DELIMITER //

CREATE TRIGGER validate_allocation_before_insert
BEFORE INSERT ON ALLOCATION
FOR EACH ROW
BEGIN
    IF NEW.authorORCID IS NULL AND NEW.charityID IS NULL THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Allocation must have either authorORCID or charityID non-null';
    END IF;
END//

CREATE TRIGGER validate_allocation_before_update
BEFORE UPDATE ON ALLOCATION
FOR EACH ROW
BEGIN
    IF NEW.authorORCID IS NULL AND NEW.charityID IS NULL THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Allocation must have either authorORCID or charityID non-null';
    END IF;
END//

DELIMITER ;


