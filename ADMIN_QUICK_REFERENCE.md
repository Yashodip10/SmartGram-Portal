# QUICK REFERENCE - Admin URLs

## Copy & Paste Ready Links

### Birth Certificates

```
All:       admin_certificates.php?type=birth
Pending:   admin_certificates.php?type=birth&status=pending
Approved:  admin_certificates.php?type=birth&status=approved
Rejected:  admin_certificates.php?type=birth&status=rejected
```

### Death Certificates

```
All:       admin_certificates.php?type=death
Pending:   admin_certificates.php?type=death&status=pending
Approved:  admin_certificates.php?type=death&status=approved
Rejected:  admin_certificates.php?type=death&status=rejected
```

### Marriage Certificates

```
All:       admin_certificates.php?type=marriage
Pending:   admin_certificates.php?type=marriage&status=pending
Approved:  admin_certificates.php?type=marriage&status=approved
Rejected:  admin_certificates.php?type=marriage&status=rejected
```

### NOC Certificates

```
All:       admin_certificates.php?type=noc
Pending:   admin_certificates.php?type=noc&status=pending
Approved:  admin_certificates.php?type=noc&status=approved
Rejected:  admin_certificates.php?type=noc&status=rejected
```

---

## HTML Menu Code

```html
<!-- Birth -->
<a href="admin_certificates.php?type=birth">Birth Certificates</a>
<a href="admin_certificates.php?type=birth&status=pending">Pending Birth</a>

<!-- Death -->
<a href="admin_certificates.php?type=death">Death Certificates</a>
<a href="admin_certificates.php?type=death&status=pending">Pending Deaths</a>

<!-- Marriage -->
<a href="admin_certificates.php?type=marriage">Marriage Certificates</a>
<a href="admin_certificates.php?type=marriage&status=pending"
  >Pending Marriages</a
>

<!-- NOC -->
<a href="admin_certificates.php?type=noc">NOC Certificates</a>
<a href="admin_certificates.php?type=noc&status=pending">Pending NOCs</a>
```

---

## PHP Navigation Code

```php
<?php
$routes = [
    'Birth' => 'admin_certificates.php?type=birth',
    'Birth Pending' => 'admin_certificates.php?type=birth&status=pending',
    'Death' => 'admin_certificates.php?type=death',
    'Death Pending' => 'admin_certificates.php?type=death&status=pending',
    'Marriage' => 'admin_certificates.php?type=marriage',
    'Marriage Pending' => 'admin_certificates.php?type=marriage&status=pending',
    'NOC' => 'admin_certificates.php?type=noc',
    'NOC Pending' => 'admin_certificates.php?type=noc&status=pending',
];

foreach ($routes as $label => $url) {
    echo "<a href='$url'>$label</a>";
}
?>
```

---

## URL Parameters

| Parameter | Values                           | Example           |
| --------- | -------------------------------- | ----------------- |
| `type`    | birth, death, marriage, noc      | `?type=birth`     |
| `status`  | all, pending, approved, rejected | `?status=pending` |
| `page`    | 1, 2, 3, ...                     | `?page=2`         |

---

## UI Guide

### 4 Status Tabs

Each type shows identical interface:

1. **All** - Shows total count
2. **Pending** - Yellow badges, showing count
3. **Approved** - Green badges, showing count
4. **Rejected** - Red badges, showing count

### Buttons

- **Pending**: Can Approve or Reject
- **Approved**: Can View Certificate (opens PDF)
- **Rejected**: No action available

### Pagination

- 10 items per page
- Navigate: First | Previous | 1 2 3... | Next | Last

---

## Database Column Mapping

| Display Column | Database Column |
| -------------- | --------------- |
| ID             | `id`            |
| Name           | `name`          |
| Details        | `details`       |
| Token          | `token_no`      |
| Date           | `created_at`    |
| Status         | `status`        |

---

## Test Your Setup

1. Click: `admin_certificates.php?type=birth`
   - Should show Birth Certificate page

2. Click: `admin_certificates.php?type=death&status=pending`
   - Should show Pending Deaths only
   - "Pending" tab should be highlighted

3. Find a pending certificate
   - Click "Approve"
   - Modal should ask to confirm
   - Certificate should move to Approved section

---

## Troubleshooting

| Issue              | Check                                        |
| ------------------ | -------------------------------------------- |
| Page won't load    | Verify admin session is set                  |
| No data shown      | Check database certificates table exists     |
| Buttons don't work | Verify PHP using prepared statements         |
| Wrong data         | Confirm database has the correct type values |

---

**Bookmark this file for quick access to all URLs!**
