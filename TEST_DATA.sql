-- ============================================================================
-- TEST DATA FOR UNIFIED CERTIFICATE SYSTEM
-- ============================================================================
-- Insert these into your certificates table to test the system
-- Uses realistic Indian names and scenarios

-- ============================================================================
-- BIRTH CERTIFICATE TEST DATA (10 records)
-- ============================================================================

INSERT INTO certificates (user_id, type, name, details, token_no, status, pdf_file_path) VALUES
(1, 'birth', 'Ansh Patel', 'Son of Rajesh Patel and Priya Patel', 'BIRTH-2024-001', 'pending', NULL),
(2, 'birth', 'Akshita Singh', 'Daughter of Arun Singh and Meera Singh', 'BIRTH-2024-002', 'approved', '/uploads/certificates/birth_BIRTH-2024-002.pdf'),
(3, 'birth', 'Vihaan Kumar', 'Son of Amit Kumar and Anjali Kumar', 'BIRTH-2024-003', 'pending', NULL),
(1, 'birth', 'Diya Sharma', 'Daughter of Vikram Sharma and Pooja Sharma', 'BIRTH-2024-004', 'approved', '/uploads/certificates/birth_BIRTH-2024-004.pdf'),
(2, 'birth', 'Arjun Verma', 'Son of Suresh Verma and Deepa Verma', 'BIRTH-2024-005', 'rejected', NULL),
(3, 'birth', 'Navya Joshi', 'Daughter of Rajiv Joshi and Sunita Joshi', 'BIRTH-2024-006', 'pending', NULL),
(4, 'birth', 'Aaryan Das', 'Son of Praveen Das and Seema Das', 'BIRTH-2024-007', 'approved', '/uploads/certificates/birth_BIRTH-2024-007.pdf'),
(1, 'birth', 'Sara Khan', 'Daughter of Mohammed Khan and Fatima Khan', 'BIRTH-2024-008', 'pending', NULL),
(5, 'birth', 'Kabir Goel', 'Son of Sanjay Goel and Sneha Goel', 'BIRTH-2024-009', 'approved', '/uploads/certificates/birth_BIRTH-2024-009.pdf'),
(2, 'birth', 'Ishita Pandey', 'Daughter of Ajay Pandey and Ritu Pandey', 'BIRTH-2024-010', 'pending', NULL);

-- ============================================================================
-- DEATH CERTIFICATE TEST DATA (8 records)
-- ============================================================================

INSERT INTO certificates (user_id, type, name, details, token_no, status, pdf_file_path) VALUES
(6, 'death', 'Ramesh Chand', 'Age 78, DOD: 2024-01-15, Cause: Natural', 'DEATH-2024-001', 'pending', NULL),
(7, 'death', 'Savitri Devi', 'Age 82, DOD: 2024-01-20, Cause: Natural', 'DEATH-2024-002', 'approved', '/uploads/certificates/death_DEATH-2024-002.pdf'),
(8, 'death', 'Mohan Lal', 'Age 75, DOD: 2024-02-01, Cause: Illness', 'DEATH-2024-003', 'pending', NULL),
(6, 'death', 'Indira Sharma', 'Age 80, DOD: 2024-02-05, Cause: Natural', 'DEATH-2024-004', 'approved', '/uploads/certificates/death_DEATH-2024-004.pdf'),
(7, 'death', 'Hari Prasad', 'Age 77, DOD: 2024-02-10, Cause: Illness', 'DEATH-2024-005', 'rejected', NULL),
(9, 'death', 'Kamla Kumari', 'Age 72, DOD: 2024-02-15, Cause: Natural', 'DEATH-2024-006', 'pending', NULL),
(10, 'death', 'Suresh Chandra', 'Age 79, DOD: 2024-02-20, Cause: Illness', 'DEATH-2024-007', 'approved', '/uploads/certificates/death_DEATH-2024-007.pdf'),
(8, 'death', 'Gita Bhanot', 'Age 76, DOD: 2024-02-28, Cause: Natural', 'DEATH-2024-008', 'pending', NULL);

-- ============================================================================
-- MARRIAGE CERTIFICATE TEST DATA (8 records)
-- ============================================================================

INSERT INTO certificates (user_id, type, name, details, token_no, status, pdf_file_path) VALUES
(11, 'marriage', 'Rajesh Kumar', 'Groom: Rajesh Kumar, Bride: Anjali Singh, Date: 2024-01-10', 'MARR-2024-001', 'pending', NULL),
(12, 'marriage', 'Arun Singh', 'Groom: Arun Singh, Bride: Priya Sharma, Date: 2024-01-15', 'MARR-2024-002', 'approved', '/uploads/certificates/marriage_MARR-2024-002.pdf'),
(13, 'marriage', 'Vikram Patel', 'Groom: Vikram Patel, Bride: Divya Joshi, Date: 2024-01-20', 'MARR-2024-003', 'pending', NULL),
(14, 'marriage', 'Rohan Das', 'Groom: Rohan Das, Bride: Neha Verma, Date: 2024-01-25', 'MARR-2024-004', 'approved', '/uploads/certificates/marriage_MARR-2024-004.pdf'),
(15, 'marriage', 'Sanjay Gupta', 'Groom: Sanjay Gupta, Bride: Sunita Yadav, Date: 2024-02-01', 'MARR-2024-005', 'rejected', NULL),
(11, 'marriage', 'Abhishek Sinha', 'Groom: Abhishek Sinha, Bride: Kavya Dutta, Date: 2024-02-05', 'MARR-2024-006', 'pending', NULL),
(16, 'marriage', 'Nikhil Kapoor', 'Groom: Nikhil Kapoor, Bride: Aisha Khan, Date: 2024-02-10', 'MARR-2024-007', 'approved', '/uploads/certificates/marriage_MARR-2024-007.pdf'),
(12, 'marriage', 'Arbaaz Ahmed', 'Groom: Arbaaz Ahmed, Bride: Zara Malik, Date: 2024-02-15', 'MARR-2024-008', 'pending', NULL);

-- ============================================================================
-- NO-OBJECTION CERTIFICATE TEST DATA (7 records)
-- ============================================================================

INSERT INTO certificates (user_id, type, name, details, token_no, status, pdf_file_path) VALUES
(17, 'noc', 'Priya Sharma', 'Purpose: Immigration to USA for work', 'NOC-2024-001', 'pending', NULL),
(18, 'noc', 'Rajesh Kumar', 'Purpose: Starting business abroad', 'NOC-2024-002', 'approved', '/uploads/certificates/noc_NOC-2024-002.pdf'),
(19, 'noc', 'Anita Singh', 'Purpose: Migration to Canada for settlement', 'NOC-2024-003', 'pending', NULL),
(20, 'noc', 'Vikram Patel', 'Purpose: Employment in Australia', 'NOC-2024-004', 'approved', '/uploads/certificates/noc_NOC-2024-004.pdf'),
(17, 'noc', 'Pooja Gupta', 'Purpose: Higher education in UK', 'NOC-2024-005', 'rejected', NULL),
(21, 'noc', 'Sanjay Verma', 'Purpose: Work visa for Singapore', 'NOC-2024-006', 'pending', NULL),
(22, 'noc', 'Meena Devi', 'Purpose: Permanent residency in New Zealand', 'NOC-2024-007', 'approved', '/uploads/certificates/noc_NOC-2024-007.pdf');

-- ============================================================================
-- VERIFICATION QUERIES
-- ============================================================================

-- Verify data was inserted
SELECT COUNT(*) as total, 
       SUM(CASE WHEN type='birth' THEN 1 ELSE 0 END) as births,
       SUM(CASE WHEN type='death' THEN 1 ELSE 0 END) as deaths,
       SUM(CASE WHEN type='marriage' THEN 1 ELSE 0 END) as marriages,
       SUM(CASE WHEN type='noc' THEN 1 ELSE 0 END) as nocs
FROM certificates;

-- Count by status
SELECT type, 
       SUM(CASE WHEN status='pending' THEN 1 ELSE 0 END) as pending,
       SUM(CASE WHEN status='approved' THEN 1 ELSE 0 END) as approved,
       SUM(CASE WHEN status='rejected' THEN 1 ELSE 0 END) as rejected,
       COUNT(*) as total
FROM certificates
GROUP BY type;

-- View all pending certificates
SELECT id, type, name, token_no, created_at FROM certificates WHERE status = 'pending' ORDER BY created_at DESC;

-- ============================================================================
-- ADMIN TESTING URLS
-- ============================================================================

/*
After inserting test data, test these URLs:

1. Birth Certificates:
   - admin_certificates.php?type=birth
   - admin_certificates.php?type=birth&status=pending
   - admin_certificates.php?type=birth&status=approved
   - admin_certificates.php?type=birth&status=rejected

2. Death Certificates:
   - admin_certificates.php?type=death
   - admin_certificates.php?type=death&status=pending

3. Marriage Certificates:
   - admin_certificates.php?type=marriage
   - admin_certificates.php?type=marriage&status=pending

4. NOC Certificates:
   - admin_certificates.php?type=noc
   - admin_certificates.php?type=noc&status=pending

Expected Results:
- Birth: 10 total, 5 pending, 3 approved, 2 rejected
- Death: 8 total, 4 pending, 3 approved, 1 rejected
- Marriage: 8 total, 4 pending, 3 approved, 1 rejected
- NOC: 7 total, 3 pending, 3 approved, 1 rejected
- TOTAL: 33 records
*/

-- ============================================================================
-- MANUAL TEST: APPROVE A CERTIFICATE
-- ============================================================================

/*
1. Navigate to: admin_certificates.php?type=birth&status=pending
2. You should see 5 pending birth certificates
3. Click "✓ Approve" button on the first one
4. Confirmation modal should appear
5. Click "Confirm"
6. Page should show success message
7. Approved count should increase, Pending count should decrease
8. Navigate to: admin_certificates.php?type=birth&status=approved
9. The approved certificate should now appear in the approved list
*/

-- ============================================================================
-- CLEANUP: DELETE ALL TEST DATA
-- ============================================================================

/*
When done testing, clean up with:

DELETE FROM certificates;
ALTER TABLE certificates AUTO_INCREMENT = 1;

Or delete specific type:

DELETE FROM certificates WHERE type = 'birth';
DELETE FROM certificates WHERE type = 'death';
DELETE FROM certificates WHERE type = 'marriage';
DELETE FROM certificates WHERE type = 'noc';
*/
