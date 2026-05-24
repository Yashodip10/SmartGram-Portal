<?php
require_once '../includes/session.php';
include '../database/db.php';
require_once __DIR__ . './../certificate/include/vendor/autoload.php';

if(isset($_POST['submit'])){

  $user_id = $_SESSION['username']; 
$full_name = $_POST['full_name'];
$father_husband_name = $_POST['father_husband_name'];
$date_of_birth = $_POST['date_of_birth'];
$gender = $_POST['gender'];
$full_address = $_POST['full_address'];
$village = $_POST['village'];
$district = $_POST['district'];
$state = $_POST['state'];
$pin_code = $_POST['pin_code'];
$purpose = $_POST['purpose'];
$purpose_details = $_POST['purpose_details'];
$identity_proof_type = $_POST['identity_proof_type'];
$service_name = 'No Objection Certificate Request';

$sql = "SELECT token_no FROM noc_certificates ORDER BY sr DESC LIMIT 1";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
$last_token_no=isset($row['token_no']) ? str_replace("noc", "", $row['token_no']):0;
$token_no = 'noc'. (int)$last_token_no + 1;

$target_dir = "../certificate/uploads/no-Objection/$user_id/";
$identity_proof_path = $target_dir . "idprof.jpg";
if (!file_exists($target_dir)) {
  mkdir($target_dir, 0777, true);
}
move_uploaded_file($_FILES["id_document"]["tmp_name"], $identity_proof_path);

// Store uploaded document in database with relative path
$relative_id_path = 'certificate/uploads/no-Objection/' . $user_id . '/idprof.jpg';
$insert_doc = "INSERT INTO uploaded_documents (token_no, document_name, file_path) VALUES ('$token_no', 'Identity Proof', '$relative_id_path')";
if (!mysqli_query($conn, $insert_doc)) {
    echo "Error storing document: " . mysqli_error($conn);
}

$mpdf = new \Mpdf\Mpdf();
  
$html =" <style>
        body {
            font-family: Arial, sans-serif;
            width: 800px;
            height: 1000px;
            margin: auto;
            padding: 20px;
            border: 2px solid black;
            position: relative;
        }
        .header {
            text-align: center;
            font-size: 22px;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 20px;
        }
        .photos {
            width: 100%;
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
            position:absolute;
            top:0;
            right:0;
        }
        .photos img {
            width: 100px;
            height: 120px;
            object-fit: cover;
            border: 1px solid black;
        }
        .section-title {
            font-size: 16px;
            font-weight: bold;
            text-decoration: underline;
            margin-bottom: 20px;
            margin-left:30%;
        }
        .details {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }
        .details th, .details td {
            padding: 8px;
            text-align: left;
        }
        .details th {
            font-weight: bold;
            width:30%;
            text-align:left;
        }
        .details td{width:70%}
        .required-star { color: red; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; margin-top:50px;}
        th, td {  padding: 14px; text-align: left; }
        th { background-color: #f2f2f2; }

          .documents{
  width:100vw;
}
  .document{
  width:100%;
}
    </style>

    <div class='header'>
        Government of Maharashtra <br>
        Residential Appllication
    </div>

    <div class='photos'>
        <img src='C:/xampp/htdocs/testing/assets/user.png' alt='Applicant Photo'>
    </div>
  <hr/>
   <table class='table table-bordered'>
        <tr><th>Full Name</th><td>[$full_name]</td></tr>
        <tr><th>Father's / Husband's Name</th><td>[$father_husband_name]</td></tr>
        <tr><th>Date of Birth</th><td>[$date_of_birth]</td></tr>
        <tr><th>Gender</th><td>[$gender]</td></tr>
        <tr><th>Full Address</th><td>[$full_address]</td></tr>
        <tr><th>Village/Town/City</th><td>[$village]</td></tr>
        <tr><th>District</th><td>[$district]</td></tr>
        <tr><th>State</th><td>[$state]</td></tr>
        <tr><th>Pin Code</th><td>[$pin_code]</td></tr>
        <tr><th>Reason for Applying</th><td>[$purpose]</td></tr>
        <tr><th>Details of the Purpose</th><td>[$purpose_details]</td></tr>
        <tr><th>Identity Proof</th><td>[$identity_proof_type]</td></tr>
        <tr><th>Declaration</th><td>I hereby declare that the above information is true and correct.</td></tr>
    </table>
    
    <table class='documents'>
     
     <tr class='document'><td><img src='$identity_proof_path' alt='death_aadhar' ></img></td></tr>
     </table>
    ";

    $mpdf->WriteHTML($html);
    $pdfDir = __DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . 'certificate' . DIRECTORY_SEPARATOR . 'generated_forms' . DIRECTORY_SEPARATOR . 'noobjection_form';
    if (!is_dir($pdfDir)) {
        mkdir($pdfDir, 0755, true);
    }
    $pdfFileName = $pdfDir . DIRECTORY_SEPARATOR . 'noc_certificate_' . $token_no . '.pdf';
    $mpdf->Output($pdfFileName,'F');
    
    
    $application_form=$pdfFileName;
    
    
    $sql="INSERT INTO `noc_certificates`  (full_name, father_husband_name, date_of_birth, gender, full_address, village, district, state, pin_code, purpose, purpose_details, identity_proof_type, identity_proof_path, user_id, token_no, request_date,application_form)
                        VALUES ('$full_name', '$father_husband_name', '$date_of_birth', '$gender', '$full_address', '$village', '$district', '$state', '$pin_code', '$purpose', '$purpose_details', '$identity_proof_type', '$identity_proof_path', '$user_id', '$token_no', NOW(),'$application_form')";

    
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
    <title>No Objection Certificate Application</title>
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
            <h1>No Objection Certificate Application</h1>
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
            <!-- SECTION 1: Personal Details -->
            <div class="form-section">
                <h2 class="section-title">SECTION 1: Personal Details</h2>
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Full Name <span class="required">*</span></label>
                        <input type="text" class="form-input" name="full_name" required>
                        <div class="helper-text">Enter your complete full name</div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Father's / Husband's Name <span class="required">*</span></label>
                        <input type="text" class="form-input" name="father_husband_name" required>
                        <div class="helper-text">Enter father's name or husband's name</div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Date of Birth <span class="required">*</span></label>
                        <input type="date" class="form-input" name="date_of_birth" required>
                        <div class="helper-text">Select your date of birth</div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Gender <span class="required">*</span></label>
                        <select class="form-select" name="gender" required>
                            <option value="">Select Gender</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                            <option value="Other">Other</option>
                        </select>
                        <div class="helper-text">Select your gender</div>
                    </div>
                </div>
            </div>

            <!-- SECTION 2: Residential Address -->
            <div class="form-section">
                <h2 class="section-title">SECTION 2: Residential Address</h2>
                <div class="form-grid">
                    <div class="form-group full-width">
                        <label class="form-label">Full Address <span class="required">*</span></label>
                        <textarea class="form-textarea" name="full_address" required placeholder="Enter complete address including house number, street, landmark"></textarea>
                        <div class="helper-text">Provide complete residential address</div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Village/Town/City <span class="required">*</span></label>
                        <input type="text" class="form-input" name="village" required>
                        <div class="helper-text">Enter the village, town, or city name</div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">District <span class="required">*</span></label>
                        <input type="text" class="form-input" name="district" required>
                        <div class="helper-text">Enter the district name</div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">State <span class="required">*</span></label>
                        <input type="text" class="form-input" name="state" value="Maharashtra" readonly>
                        <div class="helper-text">State is fixed as Maharashtra</div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Pin Code <span class="required">*</span></label>
                        <input type="number" class="form-input" name="pin_code" required>
                        <div class="helper-text">Enter 6-digit pin code</div>
                    </div>
                </div>
            </div>

            <!-- SECTION 3: Purpose of NOC -->
            <div class="form-section">
                <h2 class="section-title">SECTION 3: Purpose of NOC</h2>
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Reason for Applying <span class="required">*</span></label>
                        <select class="form-select" name="purpose" required>
                            <option value="">Select Purpose</option>
                            <option value="For Job Purpose">For Job Purpose</option>
                            <option value="For Business">For Business</option>
                            <option value="For Immigration">For Immigration</option>
                            <option value="For Loan / Property">For Loan / Property</option>
                            <option value="Other">Other</option>
                        </select>
                        <div class="helper-text">Select the main reason for NOC</div>
                    </div>
                    <div class="form-group full-width">
                        <label class="form-label">Details of the Purpose <span class="required">*</span></label>
                        <textarea class="form-textarea" name="purpose_details" required placeholder="Provide detailed explanation of why you need the NOC"></textarea>
                        <div class="helper-text">Explain the specific purpose and requirements</div>
                    </div>
                </div>
            </div>

            <!-- SECTION 4: Identity Proof -->
            <div class="form-section">
                <h2 class="section-title">SECTION 4: Identity Proof</h2>
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Select Document Type <span class="required">*</span></label>
                        <select class="form-select" name="identity_proof_type" required>
                            <option value="">Select Document</option>
                            <option value="Aadhar Card">Aadhaar Card</option>
                            <option value="PAN Card">PAN Card</option>
                            <option value="Voter ID">Voter ID</option>
                            <option value="Passport">Passport</option>
                            <option value="Ration Card">Ration Card</option>
                        </select>
                        <div class="helper-text">Choose the document you want to submit as identity proof</div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Upload Identity Document <span class="required">*</span></label>
                        <div class="file-upload" onclick="document.getElementById('id_document').click()">
                            <div class="file-upload-icon">
                                <i class="fas fa-id-card"></i>
                            </div>
                            <div class="file-upload-label">Click to upload Identity Document</div>
                            <div class="helper-text">Accepted formats: JPG, JPEG, PNG</div>
                            <div class="file-name" id="id-document-name"></div>
                        </div>
                        <input type="file" id="id_document" name="id_document" accept=".jpg,.jpeg,.png" required style="display: none;">
                    </div>
                </div>
            </div>

            <!-- SECTION 5: Declaration -->
            <div class="form-section">
                <h2 class="section-title">SECTION 5: Declaration</h2>
                <div class="declaration">
                    <input type="checkbox" id="declaration" required>
                    <label for="declaration">
                        I hereby declare that the information provided in this application is true and correct to the best of my knowledge. I understand that any false information may result in rejection of the application or legal consequences.
                    </label>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="submit-section">
                <button type="submit" name="submit" class="submit-btn">Submit Application</button>
            </div>
        </form>
    </div>

    <script>
        // File upload display
        document.getElementById('id_document').addEventListener('change', function(e) {
            const fileName = e.target.files[0] ? e.target.files[0].name : '';
            document.getElementById('id-document-name').textContent = fileName;
        });
    </script>
  </body>
</html>
