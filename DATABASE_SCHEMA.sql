-- ============================================================================
-- SMARTGRAM PORTAL - UNIFIED CERTIFICATE MANAGEMENT
-- One table for ALL certificate types (birth, death, marriage, noc)
-- ============================================================================

-- ============================================================================
-- CREATE UNIFIED CERTIFICATES TABLE
-- ============================================================================
-- This single table replaces ALL separate certificate tables:
--   - birth_certificates
--   - death_certificates  
--   - marriage_certificates
--   - noc_certificates
--   - etc.

CREATE TABLE IF NOT EXISTS certificates (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    
    -- CERTIFICATE TYPE (Critical field - filters by type)
    type ENUM('birth', 'death', 'marriage', 'noc') NOT NULL,
    
    -- GENERIC COLUMNS (Same for all certificate types)
    name VARCHAR(255) NOT NULL,        -- Applicant name
    details TEXT,                       -- Additional details/description
    token_no VARCHAR(100) NOT NULL,    -- Unique token number
    status ENUM('pending', 'approved', 'rejected') NOT NULL DEFAULT 'pending',
    
    -- TIMESTAMPS
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    -- PDF/FILE PATH
    pdf_file_path VARCHAR(255),        -- Path to generated certificate PDF
    
    -- INDEXES FOR PERFORMANCE
    INDEX idx_type (type),
    INDEX idx_status (status),
    INDEX idx_user (user_id),
    INDEX idx_token (token_no),
    INDEX idx_type_status (type, status),
    UNIQUE INDEX idx_token_unique (token_no),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ============================================================================
-- MIGRATION DATA (If migrating from old separate tables)
-- ============================================================================
-- Copy data FROM old tables TO new unified table:

-- INSERT INTO certificates (user_id, type, name, details, token_no, status, created_at, updated_at, pdf_file_path)
-- SELECT user_id, 'birth', name_of_child, description, token_no, status, created_at, updated_at, pdf_file_path FROM birth_certificates;

-- INSERT INTO certificates (user_id, type, name, details, token_no, status, created_at, updated_at, pdf_file_path)
-- SELECT user_id, 'death', name, description, token_no, status, created_at, updated_at, pdf_file_path FROM death_certificates;

-- INSERT INTO certificates (user_id, type, name, details, token_no, status, created_at, updated_at, pdf_file_path)  
-- SELECT user_id, 'marriage', groom_name, bride_name, token_no, status, created_at, updated_at, pdf_file_path FROM marriage_certificates;

-- INSERT INTO certificates (user_id, type, name, details, token_no, status, created_at, updated_at, pdf_file_path)
-- SELECT user_id, 'noc', full_name, description, token_no, status, created_at, updated_at, pdf_file_path FROM noc_certificates;

-- ============================================================================
-- QUERIES USED BY admin_certificates.php
-- ============================================================================

-- Get count of certificates by type and status
SELECT COUNT(*) as count FROM certificates WHERE type = 'birth' AND status = 'pending';

-- Get all pending certificates for specific type
SELECT id, user_id, type, name, details, status, created_at, pdf_file_path, token_no 
FROM certificates 
WHERE type = 'birth' AND status = 'pending'
ORDER BY created_at DESC
LIMIT 10 OFFSET 0;

-- Get all certificates (all statuses) for specific type
SELECT id, user_id, type, name, details, status, created_at, pdf_file_path, token_no
FROM certificates
WHERE type = 'marriage'
ORDER BY created_at DESC
LIMIT 10 OFFSET 0;

-- Approve a certificate
UPDATE certificates SET status = 'approved' WHERE id = 1;

-- Reject a certificate
UPDATE certificates SET status = 'rejected' WHERE id = 1;

-- ============================================================================
-- EXAMPLE DATA
-- ============================================================================

INSERT INTO certificates (user_id, type, name, details, token_no, status, pdf_file_path)
VALUES 
(1, 'birth', 'Rajesh Kumar', 'Son of Ramesh Kumar', 'BIRTH-2024-001', 'pending', NULL),
(2, 'birth', 'Priya Singh', 'Daughter of Arun Singh', 'BIRTH-2024-002', 'approved', '/uploads/certificates/birth_BIRTH-2024-002.pdf'),
(3, 'death', 'Mohan Lal', 'Age 75, passed on 2024-01-15', 'DEATH-2024-001', 'pending', NULL),
(4, 'marriage', 'Raj Patel', 'Groom (married to Divya)', 'MARR-2024-001', 'approved', '/uploads/certificates/marriage_MARR-2024-001.pdf'),
(5, 'noc', 'Anita Sharma', 'No objection for relocation', 'NOC-2024-001', 'rejected', NULL);

-- ============================================================================
-- QUERIES FOR FILTERING
-- ============================================================================

-- Tab 1: All certificates of a type
SELECT * FROM certificates WHERE type = 'birth'  ORDER BY created_at DESC;

-- Tab 2: Pending only
SELECT * FROM certificates WHERE type = 'birth' AND status = 'pending' ORDER BY created_at DESC;

-- Tab 3: Approved only
SELECT * FROM certificates WHERE type = 'birth' AND status = 'approved' ORDER BY created_at DESC;

-- Tab 4: Rejected only
SELECT * FROM certificates WHERE type = 'birth' AND status = 'rejected' ORDER BY created_at DESC;

-- ============================================================================
-- PERFORMANCE OPTIMIZATION
-- ============================================================================

-- Add these indexes for fast queries:
CREATE INDEX idx_type ON certificates(type);
CREATE INDEX idx_status ON certificates(status);
CREATE INDEX idx_user ON certificates(user_id);
CREATE INDEX idx_token ON certificates(token_no);
CREATE INDEX idx_type_status ON certificates(type, status);
CREATE UNIQUE INDEX idx_token_unique ON certificates(token_no);

-- ============================================================================
-- COLUMN EXPLANATIONS
-- ============================================================================

/*
id (INT, Primary Key)
  - Unique identifier for each certificate application
  - Auto-increments

user_id (INT, Foreign Key)
  - Links to users table
  - Identifies which user submitted the application
  - Multiple applications can be from same user

type (ENUM: 'birth', 'death', 'marriage', 'noc')
  - Certificate TYPE - This is the critical filter
  - Determines what kind of certificate is being requested
  - SAME Table stores all types - differentiate by this column

name (VARCHAR 255)
  - GENERIC applicant/subject name
  - For birth: child's name
  - For death: deceased person's name
  - For marriage: groom's or bride's name (apply standard)
  - For noc: applicant's name

details (TEXT)
  - Additional information specific to the certificate
  - Can store free-form text with any certificate details
  - Examples:
    * Birth: "Son of Father Name, Mother Name"
    * Death: "Aged 75, died on 2024-01-15"
    * Marriage: "Groom: Name A, Bride: Name B"
    * NOC: "Reason/Purpose for certificate"

token_no (VARCHAR 100, UNIQUE)
  - Unique reference number for tracking
  - Format: TYPE-YEAR-NUMBER (e.g., BIRTH-2024-001)
  - Must be unique across entire table
  - Users use this to track their application

status (ENUM: 'pending', 'approved', 'rejected')
  - Current state of the certificate
  - pending: Awaiting admin review/approval
  - approved: Admin has approved, certificate generated
  - rejected: Admin has rejected the application

created_at (TIMESTAMP)
  - When the application was submitted
  - Automatically set to current time
  - Used for sorting (newest first by default)

updated_at (TIMESTAMP)
  - When the record was last modified
  - Automatically updated when status changes

pdf_file_path (VARCHAR 255)
  - Path to generated PDF certificate file
  - Only filled after approval
  - Examples: /uploads/certificates/birth_BIRTH-2024-001.pdf

*/

-- ============================================================================
-- PERFORMANCE EXPECTATIONS
-- ============================================================================

/*
Query Speed with 10,000 records:
- Filter by type: ~2-5ms (with index)
- Filter by type + status: ~1-3ms (with composite index)
- Pagination (limit 10 offset 0): ~5-10ms
- Sort by date: ~10-50ms (depending on offset)

Total page load: 50-200ms (including PHP processing)

With proper indexes, this table can handle 1,000,000+ records efficiently.
*/
