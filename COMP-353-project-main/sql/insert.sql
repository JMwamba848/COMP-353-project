-- ===========================
-- ADDRESS_COUNTRY
-- ===========================
INSERT INTO ADDRESS_COUNTRY (addressID,address, countryCode) VALUES
(10, '123 Maple St, Montreal, QC', 'CA'),
(20, '456 King Rd, London, LS',   'UK'),
(30,'789 Queen Ave, New York, NY','US');
-- ===========================
-- ALL PASSWORDS aaABBB2@
-- ===========================
INSERT INTO MEMBERS ( member_ID, firstName, lastName, email, phone_NO, birthdate, addressID, m_password, role) VALUES
(1,'Alice',  'Admin',  'alice.admin@example.com',  '5141111111', '1985-01-10', 10, '$2y$10$oLHSLwn9.DejuK1tVDhTnONpz5mljklc6yT4EBYFc1rlbU0pkA7dW', 'admin'),
(2,'Bob',    'Author', 'bob.user@example.com',   '5142222222', '1990-05-20', 20, '$2y$10$PPxbtghuX/ax.qhIMvsFvuucF2mLHxdGBtfLnUF98F8I62Dqys6hm', 'author'),
(3,'Carol',  'User',   'carol.user@example.com',   '5143333333', '1995-09-15', 30, '$2y$10$sva8qLLBfhD3JirtarYBGORB4PDvOlmkzCjIqN7joPgR4vVHGlI52', 'user'),
(4,'David',  'User',   'david.user@example.com',   '4384444444', '1998-12-01', 10, '$2y$10$p5/vw3Lh0P1HGY0AmSRvouJipIa4EUG5WK5GXJp0TcgEtejMzVWH.', 'user');


-- ===========================
-- COMMITTEE
-- ===========================
INSERT INTO COMMITTEE (committee_name, Leader_ID, description, date_established) VALUES
('Editorial Board', 3, 'Oversees book selection and quality.', '2020-01-01'),
('Ethics Committee', 3, 'Handles plagiarism and ethics reports.', '2021-06-15');





-- ===========================
-- COMMITTEE_MEMBERS
-- ===========================
INSERT INTO COMMITTEE_MEMBERS (committee_name, member_ID, role, date_joined) VALUES
('Editorial Board', 2, 'Author representative', '2022-05-01'),
('Editorial Board', 3, 'Member', '2023-01-10'),
('Ethics Committee', 1, 'Chair', '2021-06-15');




