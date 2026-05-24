<?php
require_once '../includes/session.php';
include '../database/db.php';
require_once __DIR__ . './../certificate/include/vendor/autoload.php';

if(isset($_POST['birth_submit'])){
$user_id=$_SESSION['username'];
$name_of_child=$_POST['name_of_child'];
$date_of_birth=$_POST['date_of_birth'];
$gender=$_POST['gender'];
$birth_place=$_POST['birth_place'];
$birth_village=$_POST['birth_village'];
$birth_tal=$_POST['birth_tal'];
$birth_dist=$_POST['birth_dist'];
$father_name=$_POST['father_name'];
$mother_name=$_POST['mother_name'];
$father_aadhar_no=$_POST['father_aadhar_no'];
$mother_aadhar_no=$_POST['mother_aadhar_no'];
$full_address=$_POST['full_address'];
$pin_code=$_POST['pin_code'];
$mobile_no=$_POST['mobile_no'];
$service_name='Birth Certificate Request';

$sql = "SELECT token_no FROM birth_certificates ORDER BY sr DESC LIMIT 1";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
$last_token_no=isset($row['token_no']) ? str_replace("Birth", "", $row['token_no']):0;
$token_no = 'Birth'. (int)$last_token_no + 1;

$target_dir = "../certificate/uploads/birth/$user_id/";
$father_aadhar_path = $target_dir . "father_aadhar.jpg";
$mother_aadhar_path = $target_dir . "mother_aadhar.jpg";


if (!file_exists($target_dir)) {
  mkdir($target_dir, 0777, true);
}
move_uploaded_file($_FILES["father_aadhar"]["tmp_name"], $father_aadhar_path);
move_uploaded_file($_FILES["mother_aadhar"]["tmp_name"], $mother_aadhar_path);

// Store uploaded documents in database with relative paths
$relative_father_path = 'certificate/uploads/birth/' . $user_id . '/father_aadhar.jpg';
$relative_mother_path = 'certificate/uploads/birth/' . $user_id . '/mother_aadhar.jpg';

mysqli_query($conn, "INSERT INTO uploaded_documents (token_no, document_name, file_path) 
VALUES ('$token_no', 'Father Aadhaar', '$relative_father_path')") or die("Error: " . mysqli_error($conn));

mysqli_query($conn, "INSERT INTO uploaded_documents (token_no, document_name, file_path) 
VALUES ('$token_no', 'Mother Aadhaar', '$relative_mother_path')") or die("Error: " . mysqli_error($conn));

$mpdf = new \Mpdf\Mpdf();

$html ="
<style>
* { margin: 0; padding: 0; box-sizing: border-box; }
body { font-family: 'Segoe UI', Arial, sans-serif; background: white; }

.certificate {
    border: 3px solid #000;
    padding: 30px;
    background: white;
    page-break-after: avoid;
}

.cert-header {
    text-align: center;
    border-bottom: 2px solid #000;
    padding-bottom: 20px;
    margin-bottom: 25px;
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
}

.gov-logo {
    width: 60px;
    height: 60px;
    text-align: center;
    font-size: 32px;
}

.cert-title-section {
    flex: 1;
    text-align: center;
    padding: 0 20px;
}

.cert-title-section .govt-text {
    font-size: 12px;
    font-weight: 600;
    letter-spacing: 0.5px;
    margin-bottom: 5px;
}

.cert-title-section .dept-text {
    font-size: 11px;
    margin-bottom: 8px;
}

.cert-title-section h1 {
    font-size: 26px;
    font-weight: 700;
    letter-spacing: 1px;
    text-transform: uppercase;
    margin: 5px 0;
}

.cert-seal {
    width: 60px;
    height: 60px;
    text-align: center;
    font-size: 24px;
    border: 2px solid #000;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.cert-meta {
    text-align: center;
    font-size: 11px;
    margin-bottom: 15px;
    padding: 10px 0;
    background: #f5f5f5;
    border-radius: 4px;
}

.cert-meta strong { font-weight: 700; }

.section {
    margin-bottom: 20px;
    page-break-inside: avoid;
}

.section-title {
    font-size: 13px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    background: #0f172a;
    color: white;
    padding: 8px 12px;
    margin-bottom: 12px;
    border-radius: 3px;
}

.field-row {
    display: table;
    width: 100%;
    margin-bottom: 10px;
}

.field {
    display: table-cell;
    width: 50%;
    padding: 8px 12px;
    border-bottom: 1px solid #ddd;
    vertical-align: top;
}

.field.full {
    width: 100%;
}

.field-label {
    font-weight: 700;
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: #000;
    margin-bottom: 4px;
}

.field-value {
    font-size: 12px;
    color: #333;
}

.footer-section {
    margin-top: 30px;
    border-top: 2px solid #000;
    padding-top: 20px;
}

.signature-area {
    display: table;
    width: 100%;
    margin-top: 20px;
}

.signature-block {
    display: table-cell;
    width: 33.33%;
    text-align: center;
    padding: 10px;
    vertical-align: bottom;
}

.signature-line {
    border-top: 1px solid #000;
    padding-top: 5px;
    font-size: 10px;
    margin-top: 40px;
}

.disclaimer {
    font-size: 9px;
    color: #666;
    text-align: center;
    margin-top: 20px;
    padding: 10px;
    border-top: 1px solid #ddd;
    font-style: italic;
}

.content {
    padding: 20px;
}

.section {
    margin-bottom: 20px;
}

.section-title {
    font-size: 16px;
    font-weight: bold;
    color: #1e293b;
    margin-bottom: 10px;
    padding-bottom: 5px;
    border-bottom: 2px solid #3b82f6;
}

.data-table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 15px;
}

.data-table th,
.data-table td {
    padding: 8px 10px;
    text-align: left;
    border-bottom: 1px solid #e2e8f0;
}

.data-table th {
    background: #f8fafc;
    font-weight: bold;
    color: #374151;
    width: 35%;
    font-size: 12px;
}

.data-table td {
    color: #1f2937;
    font-size: 13px;
}

.documents-section {
    margin-top: 20px;
}

.document-item {
    margin-bottom: 10px;
    padding: 10px;
    background: #f8fafc;
    border-radius: 5px;
    border: 1px solid #e2e8f0;
}

.document-title {
    font-weight: bold;
    color: #374151;
    margin-bottom: 3px;
    font-size: 12px;
}

.document-name {
    color: #6b7280;
    font-style: italic;
    font-size: 11px;
}

.footer {
    background: #f8fafc;
    padding: 15px 20px;
    border-top: 2px solid #e2e8f0;
    text-align: center;
}

.declaration {
    font-size: 12px;
    color: #374151;
    margin-bottom: 15px;
    line-height: 1.4;
}

.signature-section {
    display: flex;
    justify-content: space-between;
    margin-top: 20px;
}

.signature-box {
    width: 150px;
    text-align: center;
}

.disclaimer-text {
    font-size: 9px;
    color: #666;
    text-align: center;
    margin-top: 20px;
    padding: 10px;
    border-top: 1px solid #ddd;
    font-style: italic;
}
</style>

<div class='certificate'>
    <div class='cert-header'>
        <div class='gov-logo'>🏛️</div>
        <div class='cert-title-section'>
            <div class='govt-text'>GOVERNMENT OF MAHARASHTRA</div>
            <div class='dept-text'>Department of Health & Family Welfare</div>
            <h1>Birth Certificate</h1>
        </div>
        <div class='cert-seal'>📜</div>
    </div>

    <div class='cert-meta'>
        Token No: <strong>$token_no</strong> | Date: <strong>$date_of_birth</strong>
    </div>

    <div class='section'>
        <div class='section-title'>Child Information</div>
        <div class='field-row'>
            <div class='field'>
                <div class='field-label'>Name of Child</div>
                <div class='field-value'>$name_of_child</div>
            </div>
            <div class='field'>
                <div class='field-label'>Gender</div>
                <div class='field-value'>$gender</div>
            </div>
        </div>
        <div class='field-row'>
            <div class='field'>
                <div class='field-label'>Date of Birth</div>
                <div class='field-value'>$date_of_birth</div>
            </div>
            <div class='field'>
                <div class='field-label'>Place of Birth</div>
                <div class='field-value'>$birth_place</div>
            </div>
        </div>
    </div>

    <div class='section'>
        <div class='section-title'>Parent Information</div>
        <div class='field-row'>
            <div class='field'>
                <div class='field-label'>Father's Name</div>
                <div class='field-value'>$father_name</div>
            </div>
            <div class='field'>
                <div class='field-label'>Mother's Name</div>
                <div class='field-value'>$mother_name</div>
            </div>
        </div>
        <div class='field-row'>
            <div class='field'>
                <div class='field-label'>Father's Aadhaar No</div>
                <div class='field-value'>$father_aadhar_no</div>
            </div>
            <div class='field'>
                <div class='field-label'>Mother's Aadhaar No</div>
                <div class='field-value'>$mother_aadhar_no</div>
            </div>
        </div>
    </div>

    <div class='section'>
        <div class='section-title'>Residential Address</div>
        <div class='field-row full'>
            <div class='field full'>
                <div class='field-label'>Full Address</div>
                <div class='field-value'>$full_address</div>
            </div>
        </div>
        <div class='field-row'>
            <div class='field'>
                <div class='field-label'>Village</div>
                <div class='field-value'>$birth_village</div>
            </div>
            <div class='field'>
                <div class='field-label'>Taluka</div>
                <div class='field-value'>$birth_tal</div>
            </div>
        </div>
        <div class='field-row'>
            <div class='field'>
                <div class='field-label'>District</div>
                <div class='field-value'>$birth_dist</div>
            </div>
            <div class='field'>
                <div class='field-label'>Pin Code</div>
                <div class='field-value'>$pin_code</div>
            </div>
        </div>
        <div class='field-row'>
            <div class='field'>
                <div class='field-label'>Mobile No</div>
                <div class='field-value'>$mobile_no</div>
            </div>
        </div>
    </div>

    <div class='footer-section'>
        <div class='signature-area'>
            <div class='signature-block'>
                <div class='signature-line'>Authorized Officer Signature</div>
            </div>
            <div class='signature-block'>
                <div class='signature-line'>Official Seal</div>
            </div>
            <div class='signature-block'>
                <div class='signature-line'>Date</div>
            </div>
        </div>
        <div class='disclaimer-text'>This is a computer-generated certificate issued by the Government Portal. No signature or seal is required.</div>
    </div>
</div>
";
$mpdf->WriteHTML($html);
$pdfDir = __DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . 'certificate' . DIRECTORY_SEPARATOR . 'generated_forms' . DIRECTORY_SEPARATOR . 'birth_form';
if (!is_dir($pdfDir)) {
    mkdir($pdfDir, 0755, true);
}
$pdfFileName = $pdfDir . DIRECTORY_SEPARATOR . 'birth_certificate_' . $token_no . '.pdf';
$mpdf->Output($pdfFileName,'F');


$application_form=$pdfFileName;


$sql="INSERT INTO `birth_certificates` (name_of_child, sex, date_of_birth, place_of_birth, village_of_birth, birth_tal, birth_dist, name_of_mother, name_of_father, father_aadhar_no, mother_aadhar_no, permanent_address, pin_code, mobile_no,  user_id, token_no, application_form,requested_date)
                                VALUES ('$name_of_child', '$gender', '$date_of_birth', '$birth_place', '$birth_village', '$birth_tal', '$birth_dist', '$mother_name', '$father_name', '$father_aadhar_no', '$mother_aadhar_no', '$full_address', '$pin_code', '$mobile_no', '$user_id', '$token_no', '$application_form',NOW())";


$result = mysqli_query($conn, $sql);
if (!$result) {
    die("Query Failed:1 " . mysqli_error($conn));
}

$sql2="INSERT INTO `document_requests` (user_id,service_name,token_no,requested_date,application_form)
VALUES('$user_id','$service_name','$token_no',NOW(),'$application_form')";

$result2 = mysqli_query($conn, $sql2);
if (!$result2) {
    die("Query Failed:2 " . mysqli_error($conn));
}

if($result && $result2){
    header('Location: view_application.php?id=' . urlencode($token_no));
    exit;
}
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Birth Certificate Application</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: #F9FAFB;
            min-height: 100vh;
            padding: 20px;
        }

        .form-container {
            max-width: 900px;
            margin: 0 auto;
        }

        .form-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .form-header h1 {
            font-size: 28px;
            color: #1F2937;
            margin-bottom: 8px;
        }

        .form-header p {
            color: #6B7280;
            font-size: 16px;
        }

        .progress-steps {
            display: flex;
            justify-content: center;
            margin-bottom: 40px;
            gap: 20px;
        }

        .step {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #6B7280;
            font-size: 14px;
        }

        .step.active {
            color: #4F46E5;
            font-weight: 600;
        }

        .step i {
            font-size: 16px;
        }

        .form-section {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.07);
            padding: 25px;
            margin-bottom: 20px;
            border: 1px solid #E5E7EB;
        }

        .section-title {
            font-size: 20px;
            font-weight: 600;
            color: #1F2937;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #4F46E5;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        .form-label {
            display: block;
            font-size: 14px;
            font-weight: 500;
            color: #374151;
            margin-bottom: 6px;
        }

        .required {
            color: #DC2626;
        }

        .form-input,
        .form-select,
        .form-textarea {
            width: 100%;
            height: 45px;
            padding: 12px 16px;
            border: 2px solid #E5E7EB;
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.2s ease;
            background-color: #F9FAFB;
        }

        .form-input:focus,
        .form-select:focus,
        .form-textarea:focus {
            outline: none;
            border-color: #4F46E5;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
            background-color: white;
        }

        .form-textarea {
            height: auto;
            min-height: 80px;
            resize: vertical;
        }

        .form-select {
            cursor: pointer;
        }

        .helper-text {
            font-size: 12px;
            color: #6B7280;
            margin-top: 4px;
        }

        .file-upload {
            border: 2px dashed #D1D5DB;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            background-color: #F9FAFB;
            transition: all 0.2s ease;
            cursor: pointer;
        }

        .file-upload:hover {
            border-color: #4F46E5;
            background-color: #EEF2FF;
        }

        .file-upload input[type="file"] {
            display: none;
        }

        .file-upload-label {
            font-size: 14px;
            color: #374151;
            margin-bottom: 8px;
            display: block;
        }

        .file-upload-icon {
            font-size: 24px;
            color: #6B7280;
            margin-bottom: 8px;
        }

        .file-name {
            font-size: 12px;
            color: #4F46E5;
            margin-top: 8px;
        }

        .declaration {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 16px;
            background-color: #F9FAFB;
            border-radius: 8px;
            border: 1px solid #E5E7EB;
        }

        .declaration input[type="checkbox"] {
            margin-top: 2px;
            accent-color: #4F46E5;
        }

        .declaration label {
            font-size: 14px;
            color: #374151;
            line-height: 1.5;
            cursor: pointer;
        }

        .submit-section {
            text-align: center;
            margin-top: 30px;
        }

        .submit-btn {
            background: linear-gradient(135deg, #4F46E5, #6366F1);
            color: white;
            border: none;
            padding: 14px 32px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .submit-btn:hover {
            background: linear-gradient(135deg, #3730A3, #4F46E5);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
        }

        @media (max-width: 768px) {
            .form-grid {
                grid-template-columns: 1fr;
            }

            .progress-steps {
                flex-direction: column;
                gap: 10px;
            }

            .form-section {
                padding: 20px;
            }

            .form-header h1 {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>
    <div class="form-container">
        <div class="form-header">
            <h1>Birth Certificate Application</h1>
            <p>Maharashtra Government Portal</p>
        </div>

        <div class="progress-steps">
            <div class="step active">
                <i class="fas fa-edit"></i>
                Fill Form
            </div>
            <div class="step">
                <i class="fas fa-upload"></i>
                Upload Documents
            </div>
            <div class="step">
                <i class="fas fa-paper-plane"></i>
                Submit
            </div>
        </div>

        <form action="" method="POST" enctype="multipart/form-data">
            <!-- SECTION 1: Child Details -->
            <div class="form-section">
                <h2 class="section-title">SECTION 1: Child Details</h2>
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Child Name <span class="required">*</span></label>
                        <input type="text" class="form-input" name="name_of_child" required>
                        <div class="helper-text">Enter the full name of the child</div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Date of Birth <span class="required">*</span></label>
                        <input type="date" class="form-input" name="date_of_birth" required>
                        <div class="helper-text">Select the exact date of birth</div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Gender <span class="required">*</span></label>
                        <select class="form-select" name="gender" required>
                            <option value="">Select Gender</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                            <option value="Other">Other</option>
                        </select>
                        <div class="helper-text">Select the gender of the child</div>
                    </div>
                </div>
            </div>

            <!-- SECTION 2: Place of Birth -->
            <div class="form-section">
                <h2 class="section-title">SECTION 2: Place of Birth</h2>
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Hospital/Home Name <span class="required">*</span></label>
                        <input type="text" class="form-input" name="birth_place" required>
                        <div class="helper-text">Name of the hospital or home where birth occurred</div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Village/Town/City <span class="required">*</span></label>
                        <input type="text" class="form-input" name="birth_village" required>
                        <div class="helper-text">Enter the village, town, or city name</div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Tahsil <span class="required">*</span></label>
                        <input type="text" class="form-input" name="birth_tal" required>
                        <div class="helper-text">Enter the tahsil name</div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">District <span class="required">*</span></label>
                        <input type="text" class="form-input" name="birth_dist" required>
                        <div class="helper-text">Enter the district name</div>
                    </div>
                </div>
            </div>

            <!-- SECTION 3: Parents Information -->
            <div class="form-section">
                <h2 class="section-title">SECTION 3: Parents Information</h2>
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Father's Full Name <span class="required">*</span></label>
                        <input type="text" class="form-input" name="father_name" required>
                        <div class="helper-text">Enter father's complete name</div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Mother's Full Name <span class="required">*</span></label>
                        <input type="text" class="form-input" name="mother_name" required>
                        <div class="helper-text">Enter mother's complete name</div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Father's Aadhaar Number <span class="required">*</span></label>
                        <input type="text" class="form-input" name="father_aadhar_no" required>
                        <div class="helper-text">12-digit Aadhaar number required</div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Mother's Aadhaar Number <span class="required">*</span></label>
                        <input type="text" class="form-input" name="mother_aadhar_no" required>
                        <div class="helper-text">12-digit Aadhaar number required</div>
                    </div>
                </div>
            </div>

            <!-- SECTION 4: Address Details -->
            <div class="form-section">
                <h2 class="section-title">SECTION 4: Address Details</h2>
                <div class="form-grid">
                    <div class="form-group full-width">
                        <label class="form-label">Full Residential Address <span class="required">*</span></label>
                        <textarea class="form-textarea" name="full_address" rows="3" required></textarea>
                        <div class="helper-text">Enter complete residential address</div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Pincode <span class="required">*</span></label>
                        <input type="text" class="form-input" name="pin_code" required>
                        <div class="helper-text">6-digit pincode</div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Mobile Number <span class="required">*</span></label>
                        <input type="text" class="form-input" name="mobile_no" required>
                        <div class="helper-text">10-digit mobile number</div>
                    </div>
                </div>
            </div>

            <!-- SECTION 5: Document Upload -->
            <div class="form-section">
                <h2 class="section-title">SECTION 5: Document Upload</h2>
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Father's Aadhaar Card <span class="required">*</span></label>
                        <div class="file-upload" onclick="document.getElementById('father_aadhar').click()">
                            <div class="file-upload-icon">
                                <i class="fas fa-cloud-upload-alt"></i>
                            </div>
                            <div class="file-upload-label">Click to upload Father's Aadhaar</div>
                            <div class="helper-text">Accepted formats: JPG, JPEG, PNG</div>
                            <div class="file-name" id="father-file-name"></div>
                        </div>
                        <input type="file" id="father_aadhar" name="father_aadhar" accept=".jpg,.jpeg,.png" required style="display: none;">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Mother's Aadhaar Card <span class="required">*</span></label>
                        <div class="file-upload" onclick="document.getElementById('mother_aadhar').click()">
                            <div class="file-upload-icon">
                                <i class="fas fa-cloud-upload-alt"></i>
                            </div>
                            <div class="file-upload-label">Click to upload Mother's Aadhaar</div>
                            <div class="helper-text">Accepted formats: JPG, JPEG, PNG</div>
                            <div class="file-name" id="mother-file-name"></div>
                        </div>
                        <input type="file" id="mother_aadhar" name="mother_aadhar" accept=".jpg,.jpeg,.png" required style="display: none;">
                    </div>
                </div>
            </div>

            <!-- SECTION 6: Declaration -->
            <div class="form-section">
                <h2 class="section-title">SECTION 6: Declaration</h2>
                <div class="declaration">
                    <input type="checkbox" id="declaration" required>
                    <label for="declaration">
                        I hereby declare that the information provided in this application is true and correct to the best of my knowledge. I understand that any false information may result in rejection of the application or legal consequences.
                    </label>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="submit-section">
                <button type="submit" name="birth_submit" class="submit-btn">Submit Application</button>
            </div>
        </form>
    </div>

    <script>
        // File upload display
        document.getElementById('father_aadhar').addEventListener('change', function(e) {
            const fileName = e.target.files[0] ? e.target.files[0].name : '';
            document.getElementById('father-file-name').textContent = fileName;
        });

        document.getElementById('mother_aadhar').addEventListener('change', function(e) {
            const fileName = e.target.files[0] ? e.target.files[0].name : '';
            document.getElementById('mother-file-name').textContent = fileName;
        });
    </script>
</body>
</html>
