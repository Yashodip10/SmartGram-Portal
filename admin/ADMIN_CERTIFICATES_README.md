# SmartGram Portal - Unified Certificate Management System

## Overview

This is a production-level, scalable admin panel for managing all government certificate types (Birth, Death, Marriage, Residential, NOC, Senior Citizen) in a single, reusable PHP file.

---

## 🎯 Key Features

✅ **Single Reusable File** - `admin_certificates.php` handles all certificate types  
✅ **Dynamic Tabs** - All / Pending / Approved / Rejected filtering  
✅ **Status Badges** - Color-coded (Yellow=Pending, Green=Approved, Red=Rejected)  
✅ **Search Functionality** - Search by applicant name, token number, or user ID  
✅ **Sorting** - Latest first or oldest first  
✅ **Pagination** - 10 records per page with navigation  
✅ **Smart Actions** - Context-aware buttons (Approve/Reject for pending, View for approved)  
✅ **Prepared Statements** - Secure SQL queries  
✅ **Responsive Design** - Works on mobile, tablet, desktop

---

## 📋 Usage

### Basic URLs

Control the page by using query parameters:

```
admin_certificates.php?type=birth&status=all&page=1&search=&sort=latest
admin_certificates.php?type=death&status=pending&page=1
admin_certificates.php?type=marriage&status=approved
admin_certificates.php?type=residential&search=John&sort=latest
admin_certificates.php?type=noc&status=rejected&page=2
admin_certificates.php?type=senior
```

### URL Parameters

| Parameter | Values                                           | Default | Description                              |
| --------- | ------------------------------------------------ | ------- | ---------------------------------------- |
| `type`    | birth, death, marriage, residential, noc, senior | birth   | Certificate type                         |
| `status`  | all, pending, approved, rejected                 | all     | Filter by status                         |
| `page`    | 1, 2, 3, ...                                     | 1       | Page number for pagination               |
| `search`  | any text                                         | (empty) | Search applicant name, token, or user ID |
| `sort`    | latest, oldest                                   | latest  | Sort order                               |

### Examples

```php
// View all birth certificates
<a href="admin_certificates.php?type=birth">View All Birth Certificates</a>

// View pending marriage certificates, page 2
<a href="admin_certificates.php?type=marriage&status=pending&page=2">Pending Marriages</a>

// Search for residential certificate
<a href="admin_certificates.php?type=residential&search=John&sort=latest">Search Residential</a>

// Direct to dashboard link
<a href="admin_certificates.php?type=<?php echo $_GET['type'] ?? 'birth'; ?>">Back to Certificates</a>
```

---

## 🗄️ Database Table Structure

The system works with your existing certificate tables:

### Table: `birth_certificates`

```sql
sr (INT), user_id (VARCHAR), token_no (VARCHAR), name_of_child (VARCHAR),
status (ENUM: pending, approved, rejected), created_at (TIMESTAMP),
pdf_file_path (VARCHAR), ...other fields...
```

### Table: `death_certificates`

```sql
sr (INT), user_id (VARCHAR), token_no (VARCHAR), name (VARCHAR),
status (ENUM), created_at (TIMESTAMP), pdf_file_path (VARCHAR), ...
```

### Table: `marriage_certificates` / `residential_certificates` / `noc_certificates` / `senior_citizen_certificates`

```sql
sr (INT), user_id (VARCHAR), token_no (VARCHAR), [type_specific_name_field] (VARCHAR),
status (ENUM), created_at (TIMESTAMP), pdf_file_path (VARCHAR), ...
```

---

## 🔧 Configuration

Edit the `$certificateTypes` array at the top of `admin_certificates.php` to add or modify certificate types:

```php
$certificateTypes = [
    'birth' => [
        'table' => 'birth_certificates',
        'label' => 'Birth Certificate',
        'name_field' => 'name_of_child'
    ],
    'death' => [
        'table' => 'death_certificates',
        'label' => 'Death Certificate',
        'name_field' => 'name'
    ],
    // Add more types here...
];
```

**Fields Required:**

- `table` - Database table name
- `label` - Display label (e.g., "Birth Certificate")
- `name_field` - Column name containing applicant name for display

---

## 🔐 Security Features

✅ **Prepared Statements** - All SQL queries use prepared statements to prevent SQL injection  
✅ **HTML Escaping** - All user input and database output is escaped with `htmlspecialchars()`  
✅ **Session Validation** - Requires admin session to access  
✅ **Input Validation** - Type and status parameters validated against whitelist

### Example Query (Secure)

```php
$dataQuery = "SELECT * FROM {$table} {$whereClause} ORDER BY {$orderBy} LIMIT ? OFFSET ?";
$stmt = mysqli_prepare($conn, $dataQuery);
$stmt->bind_param($paramTypes, ...$params);
$stmt->execute();
```

---

## 📊 Database Query Examples

### Get all pending birth certificates

```php
admin_certificates.php?type=birth&status=pending
```

Generates:

```sql
SELECT * FROM birth_certificates
WHERE status = 'pending'
ORDER BY created_at DESC, sr DESC
LIMIT 10 OFFSET 0;
```

### Search for specific applicant

```php
admin_certificates.php?type=death&search=John&sort=latest
```

Generates:

```sql
SELECT * FROM death_certificates
WHERE (name LIKE '%John%' OR token_no LIKE '%John%' OR user_id LIKE '%John%')
ORDER BY created_at DESC, sr DESC
LIMIT 10 OFFSET 0;
```

### Get approved marriages, page 2

```php
admin_certificates.php?type=marriage&status=approved&page=2
```

Generates:

```sql
SELECT * FROM marriage_certificates
WHERE status = 'approved'
ORDER BY created_at DESC, sr DESC
LIMIT 10 OFFSET 10;
```

---

## 🎨 UI Components

### Status Badge Styles

```css
.badge-pending   /* Yellow: #FEF3C7 */
.badge-approved  /* Green: #DCFCE7 */
.badge-rejected  /* Red: #FEE2E2 */
```

### Action Buttons

- **Pending Records** → Approve + Reject buttons
- **Approved Records** → View Certificate link
- **Rejected Records** → "Rejected" text (read-only)

### Tabs

- **All** - Shows total record count
- **Pending** - Auto-counts pending records
- **Approved** - Auto-counts approved records
- **Rejected** - Auto-counts rejected records

---

## 🔄 Admin Menu Integration

### Old Approach (Individual Files)

```
admin/marriage.php
admin/birth.php
admin/death.php
...each with duplicate code...
```

### New Approach (Unified)

```
admin/admin_certificates.php?type=marriage
admin/admin_certificates.php?type=birth
admin/admin_certificates.php?type=death
...single file, all types...
```

### Update admin.php Navigation

**Option 1: Update form action**

```php
// In admin.php, change form action:
<form method="GET" action="admin_certificates.php">
    <select name="type">
        <option value="birth">Birth Certificates</option>
        <option value="death">Death Certificates</option>
        <option value="marriage">Marriage Certificates</option>
        ...
    </select>
    <select name="status">
        <option value="all">All</option>
        <option value="pending">Pending</option>
        <option value="approved">Approved</option>
        <option value="rejected">Rejected</option>
    </select>
    <button>Go</button>
</form>
```

**Option 2: Use admin_router.php**
Include `admin_router.php` after old key handlers in admin.php:

```php
// Additional navigation routing
include 'admin_router.php';
```

---

## 📈 Performance Considerations

✅ **Pagination** - Prevents loading 1000s of records  
✅ **Prepared Statements** - Faster execution than string concatenation  
✅ **Single Query** - Uses efficient `COUNT(*)` for pagination  
✅ **Indexed Columns** - Ensure `status`, `token_no`, `user_id` are indexed

### Recommended Database Indexes

```sql
CREATE INDEX idx_status ON birth_certificates(status);
CREATE INDEX idx_token ON birth_certificates(token_no);
CREATE INDEX idx_user_id ON birth_certificates(user_id);
CREATE INDEX idx_created_at ON birth_certificates(created_at DESC);
```

---

## 🚀 Deployment Checklist

- [ ] Override individual certificate admin files (birth.php, death.php, etc.)
- [ ] Keep admin_certificates.php as main interface
- [ ] Update admin navigation menu with new URLs
- [ ] Test all certificate types
- [ ] Test search functionality
- [ ] Test pagination
- [ ] Verify status badges display correctly
- [ ] Test approve/reject actions
- [ ] Verify database updates on approve/reject
- [ ] Check responsive design on mobile
- [ ] Validate security with prepared statements

---

## 📝 Future Enhancements

```markdown
- Bulk actions (select multiple, approve/reject all)
- Export to CSV/Excel
- Advanced filters (date range, user ID range)
- Audit log for actions
- Custom email notifications on approve/reject
- Certificate template preview
- Admin notes/comments on applications
- Batch processing for similar records
- API endpoint for programmatic access
```

---

## 🆘 Troubleshooting

### "No Records Found" appears

- Verify certificate type exists in `$certificateTypes`
- Check database table name is correct
- Ensure records exist with correct status in database

### Search not working

- Check if `name_field` contains the data you're searching
- Verify all three fields exist: `name_field`, `token_no`, `user_id`
- Check browser console for any JavaScript errors

### Actions not working

- Verify admin session is active
- Check POST data is being sent correctly
- Verify `document_requests` table exists for status sync

### Pagination numbers incorrect

- Verify `LIMIT` and `OFFSET` are calculating correctly
- Check total record count query

---

## 📞 Support

For issues or enhancements:

1. Check database structure matches expected schema
2. Verify all tables have `status` column with ENUM('pending', 'approved', 'rejected')
3. Ensure admin session is properly initialized
4. Check browser console for JavaScript errors
5. Review PHP error logs

---

**Version:** 1.0  
**Last Updated:** April 2026  
**Status:** Production Ready
