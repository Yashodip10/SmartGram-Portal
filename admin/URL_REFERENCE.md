# Quick Reference - URL Parameters for admin_certificates.php

## Basic URL Structure

```
admin_certificates.php?type=<TYPE>&status=<STATUS>&page=<PAGE>&search=<SEARCH>&sort=<SORT>
```

## Certificate Types

| Type          | Table                       | Label                      |
| ------------- | --------------------------- | -------------------------- |
| `birth`       | birth_certificates          | Birth Certificate          |
| `death`       | death_certificates          | Death Certificate          |
| `marriage`    | marriage_certificates       | Marriage Certificate       |
| `residential` | residential_certificates    | Residential Certificate    |
| `noc`         | noc_certificates            | No-Objection Certificate   |
| `senior`      | senior_citizen_certificates | Senior Citizen Certificate |

## Status Values

- `pending` - Waiting for approval (yellow badge)
- `approved` - Approved (green badge)
- `rejected` - Rejected (red badge)
- (empty) - Show all statuses

## URL Examples

### View All Birth Certificates

```
admin_certificates.php?type=birth
```

### View Pending Marriage Certificates

```
admin_certificates.php?type=marriage&status=pending
```

### View Approved Deaths (Page 2)

```
admin_certificates.php?type=death&status=approved&page=2
```

### Search for "John" in Residential Certificates

```
admin_certificates.php?type=residential&search=john
```

### View Latest NOC Certificates

```
admin_certificates.php?type=noc&sort=latest
```

### Oldest Senior Citizen Certificates

```
admin_certificates.php?type=senior&sort=oldest
```

### Complex Query: Search + Filter + Sort + Page

```
admin_certificates.php?type=birth&status=pending&search=kumar&sort=latest&page=1
```

## Query Parameter Details

### type (REQUIRED)

- **Values**: birth, death, marriage, residential, noc, senior
- **Purpose**: Determines which certificate table to query
- **Example**: `?type=marriage`

### status (OPTIONAL)

- **Values**: pending, approved, rejected, (or omit)
- **Purpose**: Filter by application status
- **Default**: Shows all statuses
- **Example**: `?type=birth&status=approved`

### page (OPTIONAL)

- **Values**: 1, 2, 3, ...
- **Purpose**: Pagination (10 items per page)
- **Default**: 1
- **Example**: `?type=death&page=2`

### search (OPTIONAL)

- **Values**: Any text string
- **Purpose**: Search across name, token number, user ID
- **Default**: No search filter
- **Example**: `?type=residential&search=kumar`

### sort (OPTIONAL)

- **Values**: latest, oldest
- **Purpose**: Sort by created date
- **Default**: latest (newest first)
- **Example**: `?type=noc&sort=oldest`

## Tab Navigation

The page displays 4 tabs (all automatically count):

1. **All** - Shows all records
2. **Pending** - Shows only pending (automatically links to `&status=pending`)
3. **Approved** - Shows only approved (automatically links to `&status=approved`)
4. **Rejected** - Shows only rejected (automatically links to `&status=rejected`)

## Typical Admin Workflows

### Morning Check - Review New Applications

```
admin_certificates.php?type=marriage&status=pending&sort=oldest
```

### Approve Marriages from Yesterday

```
admin_certificates.php?type=marriage&status=pending&search=2024-01-15
```

### Find Specific Applicant

```
admin_certificates.php?type=birth&search=john%20doe
```

### Review Rejected Applications

```
admin_certificates.php?type=death&status=rejected
```

### Check Generated Certificates

```
admin_certificates.php?type=residential&status=approved
```

## Button Actions on Each Page

### Pending Records

- **Approve** - Moves to approved status, generates certificate
- **Reject** - Rejects application, shows reason

### Approved Records

- **View Certificate** - Opens the generated PDF
- **Download** - Downloads certificate with PDF name

### Rejected Records

- No action available (informational only)

## Integration Tips

### Dashboard Links

```html
<a href="admin_certificates.php?type=birth">View Birth Certificates</a>
<a href="admin_certificates.php?type=birth&status=pending">Pending Birth</a>
<a href="admin_certificates.php?type=birth&status=approved">Approved Birth</a>
```

### Menu Integration

```php
$menu_items = [
    'Marriage Pendings' => 'admin_certificates.php?type=marriage&status=pending',
    'Birth Approved' => 'admin_certificates.php?type=birth&status=approved',
    'All Death Certificates' => 'admin_certificates.php?type=death',
];
```

### Widget Count

```php
$pending = getPendingCountByType($conn, 'birth');
// Display as: <span class="badge">$pending</span>
```

## URL Encoding Notes

### Special Characters

- Spaces: Use `%20` or `+`
- `?` in search: `%3F`
- `&` in search: `%26`

### Safe Search Examples

```
admin_certificates.php?type=birth&search=o%20brien
admin_certificates.php?type=marriage&search=smith%20jones
admin_certificates.php?type=residential&search=plot%2050
```

## Common Issues & Fixes

### Issue: Page not showing data

**Solution**: Check if `type` parameter is one of: birth, death, marriage, residential, noc, senior

### Issue: Search not working

**Solution**: Try with simpler search term. Special characters may need URL encoding.

### Issue: Pagination broken

**Solution**: Ensure `page` parameter is a number. System shows 10 items per page.

### Issue: Sort not working

**Solution**: Only `latest` or `oldest` are valid. Default is `latest`.

### Issue: Status filter showing wrong count

**Solution**: Clear browser cache. Database must have status column with ENUM values.

## Performance Tips

### For Large Datasets

- Add database index: `CREATE INDEX idx_birth_created ON birth_certificates(created_at DESC);`
- Use pagination regularly (don't view all 10,000 records at once)
- Use search filters to narrow results before paginating

### For Frequent Searches

- Bookmark common search URLs:
  - Pending today: `?type=birth&status=pending&sort=oldest`
  - My searches: Create saved links in admin dashboard

### For Reports

- Use `sort=oldest` when reviewing from beginning
- Use `sort=latest` when checking recent applications
- Combine with status for specific reports

## Default Behaviors

| Parameter | Default | Auto-Generated   | Notes                        |
| --------- | ------- | ---------------- | ---------------------------- |
| type      | (none)  | Error if missing | Required parameter           |
| status    | All     | Omit for all     | Optional filter              |
| page      | 1       | From pagination  | Auto-paginated to max        |
| search    | (none)  | Optional         | Case-insensitive LIKE query  |
| sort      | latest  | Buttons          | Toggle between latest/oldest |

## Response Codes

- **200 OK** - Valid request, data displayed
- **400 Bad Request** - Invalid certificate type
- **403 Forbidden** - Admin not logged in (redirects to login)
- **500 Server Error** - Database connection failure

## Data Validation

- All parameters are validated on server side
- SQL injection prevented with prepared statements
- HTML injection prevented with htmlspecialchars()
- File paths validated and normalized

## Session Requirements

Must have admin session with:

```php
$_SESSION['admin'] // Must be set
```

If not, redirects to `login.php`
