<?php
/**
 * IMPLEMENTATION GUIDE - How to Use admin_certificates.php
 * 
 * This file shows practical examples of how to:
 * 1. Link to the unified certificate panel
 * 2. Customize the configuration
 * 3. Integrate with existing admin menu
 * 4. Create quick-access buttons
 */

/**
 * ===========================================================================
 * EXAMPLE 1: Basic Links to Certificate Management
 * ===========================================================================
 */

// Direct link examples:
$links = [
    'View All Birth Certificates' => 'admin_certificates.php?type=birth',
    'Pending Marriages' => 'admin_certificates.php?type=marriage&status=pending',
    'Approved Deaths' => 'admin_certificates.php?type=death&status=approved',
    'Rejected Residential' => 'admin_certificates.php?type=residential&status=rejected',
    'Search NOC' => 'admin_certificates.php?type=noc&search=name&sort=latest',
];

// Output in HTML:
// <?php foreach($links as $label => $url): ?>
//   <a href="<?php echo $url; ?>" class="btn"><?php echo $label; ?></a>
// <?php endfor; ?>


/**
 * ===========================================================================
 * EXAMPLE 2: Dashboard Widget - Show Pending Count
 * ===========================================================================
 */

// In your admin dashboard (admin.php), add this to show pending counts:

function getPendingCountByType($conn, $type) {
    $config = [
        'birth' => 'birth_certificates',
        'death' => 'death_certificates',
        'marriage' => 'marriage_certificates',
        'residential' => 'residential_certificates',
        'noc' => 'noc_certificates',
        'senior' => 'senior_citizen_certificates'
    ];
    
    if (!isset($config[$type])) return 0;
    
    $table = $config[$type];
    $query = "SELECT COUNT(*) as count FROM {$table} WHERE status = 'pending'";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);
    return $row['count'] ?? 0;
}

// Usage:
// $birth_pending = getPendingCountByType($conn, 'birth');
// $death_pending = getPendingCountByType($conn, 'death');
// Display in dashboard: <span class="badge"><?php echo $birth_pending; ?></span>


/**
 * ===========================================================================
 * EXAMPLE 3: Update admin.php Navigation Menu
 * ===========================================================================
 */

// OLD WAY (individual files - DEPRECATED):
// if($_GET['key']=='Marriage Pendings'){ include '../certificate/marriage.php'; }
// if($_GET['key']=='Birth Pendings'){ include '../certificate/birth.php'; }

// NEW WAY (unified system - RECOMMENDED):
// Add this to admin.php after session check:

function handleCertificateNavigation($key) {
    $navigationMap = [
        // Marriage
        'Marriage Pendings' => 'admin_certificates.php?type=marriage&status=pending',
        'Marriage Approved' => 'admin_certificates.php?type=marriage&status=approved',
        'Marriage Rejected' => 'admin_certificates.php?type=marriage&status=rejected',
        
        // Birth
        'Birth Pendings' => 'admin_certificates.php?type=birth&status=pending',
        'Birth Approved' => 'admin_certificates.php?type=birth&status=approved',
        'Birth Rejected' => 'admin_certificates.php?type=birth&status=rejected',
        
        // Death
        'Death Pendings' => 'admin_certificates.php?type=death&status=pending',
        'Death Approved' => 'admin_certificates.php?type=death&status=approved',
        'Death Rejected' => 'admin_certificates.php?type=death&status=rejected',
        
        // Residential
        'Residential Pendings' => 'admin_certificates.php?type=residential&status=pending',
        'Residential Approved' => 'admin_certificates.php?type=residential&status=approved',
        'Residential Rejected' => 'admin_certificates.php?type=residential&status=rejected',
        
        // NOC
        'No objection Pendings' => 'admin_certificates.php?type=noc&status=pending',
        'No objection Approved' => 'admin_certificates.php?type=noc&status=approved',
        'No objection Rejected' => 'admin_certificates.php?type=noc&status=rejected',
        
        // Senior Citizen
        'Senior Citizen Pendings' => 'admin_certificates.php?type=senior&status=pending',
        'Senior Citizen Approved' => 'admin_certificates.php?type=senior&status=approved',
        'Senior Citizen Rejected' => 'admin_certificates.php?type=senior&status=rejected',
    ];
    
    if (isset($navigationMap[$key])) {
        header("Location: " . $navigationMap[$key]);
        exit;
    }
    
    return null;
}

// In admin.php, replace old certificate handling with:
// if (isset($_GET['key'])) {
//     handleCertificateNavigation($_GET['key']);
// }


/**
 * ===========================================================================
 * EXAMPLE 4: Quick Dashboard Stats Section
 * ===========================================================================
 */

// Add this HTML to admin dashboard:
?>

<!-- ADMIN DASHBOARD STATS EXAMPLE -->
<style>
    .cert-dashboard {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }
    
    .cert-card {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 20px;
        text-align: center;
    }
    
    .cert-card:hover {
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        cursor: pointer;
    }
    
    .cert-icon {
        font-size: 32px;
        margin-bottom: 12px;
    }
    
    .cert-label {
        font-size: 14px;
        color: #6b7280;
        margin-bottom: 8px;
    }
    
    .cert-count {
        font-size: 24px;
        font-weight: 700;
        color: #111827;
    }
    
    .cert-action {
        display: inline-block;
        margin-top: 12px;
        padding: 8px 16px;
        background: #4f46e5;
        color: white;
        border-radius: 8px;
        text-decoration: none;
        font-size: 12px;
        font-weight: 600;
    }
</style>

<?php
// PHP Code to generate cards:
$certificates = [
    ['type' => 'birth', 'label' => 'Birth', 'icon' => '👶'],
    ['type' => 'death', 'label' => 'Death', 'icon' => '📋'],
    ['type' => 'marriage', 'label' => 'Marriage', 'icon' => '💍'],
    ['type' => 'residential', 'label' => 'Residential', 'icon' => '🏠'],
    ['type' => 'noc', 'label' => 'No-Objection', 'icon' => '✅'],
    ['type' => 'senior', 'label' => 'Senior Citizen', 'icon' => '👴'],
];
?>

<!-- RENDER cards in HTML: -->
<div class="cert-dashboard">
    <?php foreach ($certificates as $cert): ?>
        <div class="cert-card">
            <div class="cert-icon"><?php echo $cert['icon']; ?></div>
            <div class="cert-label"><?php echo $cert['label']; ?> Certificates</div>
            <div class="cert-count">
                <!-- Count would be fetched from DB -->
                <?php // echo getPendingCountByType($conn, $cert['type']); ?>
            </div>
            <a href="admin_certificates.php?type=<?php echo $cert['type']; ?>" class="cert-action">
                View →
            </a>
        </div>
    <?php endforeach; ?>
</div>


<?php
/**
 * ===========================================================================
 * EXAMPLE 5: Custom Configuration for New Certificate Types
 * ===========================================================================
 */

// To add a new certificate type, edit admin_certificates.php and add to $certificateTypes:
/*
$certificateTypes = [
    // ... existing types ...
    
    'income' => [
        'table' => 'income_certificates',
        'label' => 'Income Certificate',
        'name_field' => 'applicant_name'
    ],
    
    'caste' => [
        'table' => 'caste_certificates',
        'label' => 'Caste Certificate',
        'name_field' => 'full_name'
    ],
];
*/

// Then access with:
// admin_certificates.php?type=income
// admin_certificates.php?type=caste


/**
 * ===========================================================================
 * EXAMPLE 6: Programmatic Access for Reports
 * ===========================================================================
 */

function getCertificateStats($conn, $type) {
    $config = [
        'birth' => 'birth_certificates',
        'death' => 'death_certificates',
        'marriage' => 'marriage_certificates',
        'residential' => 'residential_certificates',
        'noc' => 'noc_certificates',
        'senior' => 'senior_citizen_certificates'
    ];
    
    if (!isset($config[$type])) return null;
    
    $table = $config[$type];
    
    $query = "
        SELECT 
            COUNT(*) as total,
            SUM(CASE WHEN status='pending' THEN 1 ELSE 0 END) as pending,
            SUM(CASE WHEN status='approved' THEN 1 ELSE 0 END) as approved,
            SUM(CASE WHEN status='rejected' THEN 1 ELSE 0 END) as rejected
        FROM {$table}
    ";
    
    $result = mysqli_query($conn, $query);
    return mysqli_fetch_assoc($result);
}

// Usage:
// $stats = getCertificateStats($conn, 'birth');
// echo "Total: {$stats['total']}, Pending: {$stats['pending']}, Approved: {$stats['approved']}";


/**
 * ===========================================================================
 * EXAMPLE 7: Export and Permission Checks
 * ===========================================================================
 */

function canAccessCertificatePanel($admin_level) {
    // Define permission levels
    $allowed_levels = ['super_admin', 'certificate_admin', 'officer'];
    return in_array($admin_level, $allowed_levels);
}

// In admin_certificates.php, after session check, add:
// if (!canAccessCertificatePanel($_SESSION['admin_level'])) {
//     die("Access Denied");
// }


/**
 * ===========================================================================
 * EXAMPLE 8: Integration with Email Notifications
 * ===========================================================================
 */

function sendApprovalEmail($conn, $type, $token_no, $user_email) {
    $config = [
        'birth' => 'Birth Certificate',
        'death' => 'Death Certificate',
        'marriage' => 'Marriage Certificate',
        'residential' => 'Residential Certificate',
        'noc' => 'No-Objection Certificate',
        'senior' => 'Senior Citizen Certificate'
    ];
    
    $label = $config[$type] ?? 'Certificate';
    
    // Send email notification
    $subject = "Your {$label} has been Approved";
    $message = "Your {$label} application (Token: {$token_no}) has been approved. Please login to download.";
    
    // mail($user_email, $subject, $message);
}

// Call this after successful approve action in admin_certificates.php


/**
 * ===========================================================================
 * MIGRATION STEPS FROM OLD SYSTEM TO NEW
 * ===========================================================================
 */

/*

STEP 1: BACKUP
- Backup database
- Backup existing admin files

STEP 2: CREATE NEW FILE
- Create admin_certificates.php in admin folder

STEP 3: TEST
- Access admin_certificates.php?type=birth
- Test all tabs, search, pagination
- Test approve/reject actions
- Verify status updates in database

STEP 4: UPDATE NAVIGATION
- Update admin.php menu items to link to new system
- Or use admin_router.php to map old keys

STEP 5: REMOVE OLD FILES
- Keep backup of old admin certificate files
- Delete old files: admin/marriage.php, admin/birth.php, etc.

STEP 6: MONITOR
- Check admin usage logs
- Monitor for any errors
- Gather feedback

STEP 7: OPTIMIZE
- Add database indexes if needed
- Consider caching frequently accessed stats
- Archive old completed records if database is large

*/

/**
 * ===========================================================================
 * PERFORMANCE OPTIMIZATION TIPS
 * ===========================================================================
 */

// 1. Add database indexes (run in phpMyAdmin):
/*
CREATE INDEX idx_birth_status ON birth_certificates(status);
CREATE INDEX idx_birth_token ON birth_certificates(token_no);
CREATE INDEX idx_birth_user ON birth_certificates(user_id);
CREATE INDEX idx_birth_created ON birth_certificates(created_at DESC);

// Repeat for all other certificate tables
*/

// 2. Enable query caching in PHP:
/*
$cache_key = "cert_stats_{$type}";
if ($cached = apcu_fetch($cache_key)) {
    $stats = $cached;
} else {
    $stats = getCertificateStats($conn, $type);
    apcu_store($cache_key, $stats, 3600); // Cache for 1 hour
}
*/

// 3. Use LIMIT for initial query to avoid timeout:
// Already implemented in admin_certificates.php with pagination

?>
