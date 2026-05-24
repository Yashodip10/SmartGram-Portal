<?php
/**
 * Admin Router - Maps old navigation keys to new unified admin_certificates.php
 * Called from admin.php POST submissions
 */

// Mapping of old keys to new unified interface
$navigationMap = [
    // Marriage certificates
    'Marriage Pendings' => 'admin_certificates.php?type=marriage&status=pending',
    'Marriage Approved' => 'admin_certificates.php?type=marriage&status=approved',
    'Marriage Rejected' => 'admin_certificates.php?type=marriage&status=rejected',
    
    // Birth certificates
    'Birth Pendings' => 'admin_certificates.php?type=birth&status=pending',
    'Birth Approved' => 'admin_certificates.php?type=birth&status=approved',
    'Birth Rejected' => 'admin_certificates.php?type=birth&status=rejected',
    
    // Death certificates
    'Death Pendings' => 'admin_certificates.php?type=death&status=pending',
    'Death Approved' => 'admin_certificates.php?type=death&status=approved',
    'Death Rejected' => 'admin_certificates.php?type=death&status=rejected',
    
    // Residential certificates
    'Residential Pendings' => 'admin_certificates.php?type=residential&status=pending',
    'Residential Approved' => 'admin_certificates.php?type=residential&status=approved',
    'Residential Rejected' => 'admin_certificates.php?type=residential&status=rejected',
    
    // No Objection Certificates (NOC)
    'No objection Pendings' => 'admin_certificates.php?type=noc&status=pending',
    'No objection Approved' => 'admin_certificates.php?type=noc&status=approved',
    'No objection Rejected' => 'admin_certificates.php?type=noc&status=rejected',
    
    // Senior Citizen certificates
    'Senior Citizen Pendings' => 'admin_certificates.php?type=senior&status=pending',
    'Senior Citizen Approved' => 'admin_certificates.php?type=senior&status=approved',
    'Senior Citizen Rejected' => 'admin_certificates.php?type=senior&status=rejected',
];

$key = $_POST['key'] ?? '';

if (isset($navigationMap[$key])) {
    header("Location: " . $navigationMap[$key]);
    exit;
}

// If key not found, redirect to dashboard
header("Location: admin.php?key=Dashboard");
exit;
