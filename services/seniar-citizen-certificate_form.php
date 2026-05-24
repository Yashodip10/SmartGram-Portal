<?php
require_once '../includes/session.php';
include '../database/db.php';
require_once __DIR__ . './../certificate/include/vendor/autoload.php';

if(isset($_POST['submit'])){
  $user_id = $_SESSION['username']; // Assuming user is logged in
  $full_name = $_POST['full_name'];
  $date_of_birth = $_POST['date_of_birth'];
  $age = $_POST['age'];
  $gender = $_POST['gender'];
  $father_or_husband_name = $_POST['father_or_husband_name'];
  // $full_address = $_POST['full_address'];
  $village_town_city = $_POST['village_town_city'];
  $taluka = $_POST['taluka'];
  $full_address = $_POST['full_address'];
  $district = $_POST['district'];
  $state=$_POST['state'];
  $pin_code = $_POST['pin_code'];
  $identity_proof_type = $_POST['identity_proof_type'];
  $id_document_no = $_POST['id_document_no'];
  $age_proof_type = $_POST['age_proof_type'];
  $age_document_no = $_POST['age_document_no'];
  $requested_date = date("Y-m-d"); // Captures today's date
  $status = 'Pending';
  $service_name = 'Senior Citizen Certificate Request';

  $sql = "SELECT token_no FROM senior_citizen_certificates ORDER BY sr DESC LIMIT 1";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
$last_token_no=isset($row['token_no']) ? str_replace("Senior_citizen", "", $row['token_no']):0;
$token_no = 'Senior_citizen'. (int)$last_token_no + 1;

$target_dir = "../certificate/uploads/senior_citizen/$user_id/";
$identity_proof_document= $target_dir . "idprof.jpg";
$age_proof_document = $target_dir . "ageprof.jpg";
if (!file_exists($target_dir)) {
  mkdir($target_dir, 0777, true);
}
move_uploaded_file($_FILES["id_document"]["tmp_name"], $identity_proof_document);
move_uploaded_file($_FILES["age_document"]["tmp_name"], $age_proof_document);

// Store uploaded documents in database with relative paths
$relative_id_doc = 'certificate/uploads/senior_citizen/' . $user_id . '/idprof.jpg';
$relative_age_doc = 'certificate/uploads/senior_citizen/' . $user_id . '/ageprof.jpg';

if (!mysqli_query($conn, "INSERT INTO uploaded_documents (token_no, document_name, file_path) VALUES ('$token_no', 'Identity Proof', '$relative_id_doc')")) {
    echo "Error storing ID document: " . mysqli_error($conn);
}
if (!mysqli_query($conn, "INSERT INTO uploaded_documents (token_no, document_name, file_path) VALUES ('$token_no', 'Age Proof', '$relative_age_doc')")) {
    echo "Error storing age document: " . mysqli_error($conn);
}

$mpdf = new \Mpdf\Mpdf();

$html ="<style>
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
        .details td{width:70%;}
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
        NoObjection Application
    </div>
    
    <hr/>
 
    <table class='table table-bordered'>
        <tr><th>Full Name</th><td>[$full_name]</td></tr>
        <tr><th>Date of Birth</th><td>[$date_of_birth]</td></tr>
        <tr><th>Age</th><td>[$age]</td></tr>
        <tr><th>Gender</th><td>[$gender]</td></tr>
        <tr><th>Father's / Husband's Name</th><td>[$father_or_husband_name]</td></tr>
        <tr><th>Full Address</th><td>[$full_address]</td></tr>
        <tr><th>Village/Town/City</th><td>[$village_town_city]</td></tr>
        <tr><th>taluka</th><td>[$taluka]</td></tr>
        <tr><th>District</th><td>[$district]</td></tr>
        <tr><th>State</th><td>[$state]</td></tr>
        <tr><th>Pin Code</th><td>[$pin_code]</td></tr>
        <tr><th>Identity Proof</th><td>[$identity_proof_type]</td></tr>
        <tr><th>Uploaded Document</th><td>[$id_document_no]</td></tr>
        <tr><th>Age Proof</th><td>[$age_proof_type]</td></tr>
        <tr><th>Uploaded Age Proof</th><td>[$age_document_no]</td></tr>
        <tr><th>Declaration</th><td>I hereby declare that the above information is true and correct.</td></tr>
    </table>
    
    <table class='documents'>
     
     <tr class='document'><td><img src='$identity_proof_document' alt='death_aadhar' ></img></td></tr>
     <tr class='document'><td><img src='$age_proof_document' alt='death_aadhar' ></img></td></tr>
     </table>
    ";

    $mpdf->WriteHTML($html);
$pdfDir = __DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . 'certificate' . DIRECTORY_SEPARATOR . 'generated_forms' . DIRECTORY_SEPARATOR . 'seniar_citizen_form';
if (!is_dir($pdfDir)) {
    mkdir($pdfDir, 0755, true);
}
$pdfFileName = $pdfDir . DIRECTORY_SEPARATOR . 'senior_citizen_' . $token_no . '.pdf';
$mpdf->Output($pdfFileName,'F');


$application_form=$pdfFileName;

$sql="INSERT INTO `senior_citizen_certificates`  (token_no, full_name, date_of_birth, age, gender, father_or_husband_name,  village_town_city, taluka, district, pin_code, identity_proof_type, id_document_no, identity_proof_document, age_proof_type, age_document_no, age_proof_document, requested_date, user_id,application_form) 
        VALUES 
        ('$token_no', '$full_name', '$date_of_birth', '$age', '$gender', '$father_or_husband_name', '$village_town_city', '$taluka', '$district', '$pin_code', '$identity_proof_type', '$id_document_no', '$identity_proof_document', '$age_proof_type', '$age_document_no', '$age_proof_document',  NOW(), '$user_id','$application_form')";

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
    <title>Senior Citizen Certificate Application</title>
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
            <h1><i class="fas fa-user-shield"></i> Senior Citizen Certificate Application</h1>
            <p>Government of Maharashtra - Department of Social Welfare</p>
        </div>

        <div class="progress-steps">
            <div class="step active">
                <i class="fas fa-user"></i>
                Personal Details
            </div>
            <div class="step">
                <i class="fas fa-map-marker-alt"></i>
                Address
            </div>
            <div class="step">
                <i class="fas fa-id-card"></i>
                Documents
            </div>
            <div class="step">
                <i class="fas fa-check-circle"></i>
                Declaration
            </div>
        </div>

        <form action="" method="POST" enctype="multipart/form-data">
            <!-- Personal Details Section -->
            <div class="form-section">
                <div class="section-title">
                    <i class="fas fa-user"></i> Personal Details
                </div>
                <div class="form-grid">
                    <div class="form-group full-width">
                        <label class="form-label">
                            Full Name <span class="required">*</span>
                        </label>
                        <input type="text" class="form-input" name="full_name" required placeholder="Enter your full name">
                    </div>
                    <div class="form-group">
                        <label class="form-label">
                            Date of Birth <span class="required">*</span>
                        </label>
                        <input type="date" class="form-input" name="date_of_birth" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">
                            Age <span class="required">*</span>
                        </label>
                        <input type="number" class="form-input" name="age" min="60" required placeholder="Age must be 60+">
                        <div class="helper-text">Minimum age requirement: 60 years</div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">
                            Gender <span class="required">*</span>
                        </label>
                        <select class="form-select" name="gender" required>
                            <option value="">Select Gender</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    <div class="form-group full-width">
                        <label class="form-label">
                            Father's / Husband's Name <span class="required">*</span>
                        </label>
                        <input type="text" class="form-input" name="father_or_husband_name" required placeholder="Enter father's or husband's name">
                    </div>
                </div>
            </div>

            <!-- Residential Address Section -->
            <div class="form-section">
                <div class="section-title">
                    <i class="fas fa-map-marker-alt"></i> Residential Address
                </div>
                <div class="form-grid">
                    <div class="form-group full-width">
                        <label class="form-label">
                            Full Address <span class="required">*</span>
                        </label>
                        <textarea class="form-textarea" name="full_address" required placeholder="Enter complete residential address"></textarea>
                    </div>
                    <div class="form-group">
                        <label class="form-label">
                            Village/Town/City <span class="required">*</span>
                        </label>
                        <input type="text" class="form-input" name="village_town_city" required placeholder="Enter village/town/city">
                    </div>
                    <div class="form-group">
                        <label class="form-label">
                            Taluka <span class="required">*</span>
                        </label>
                        <input type="text" class="form-input" name="taluka" required placeholder="Enter taluka">
                    </div>
                    <div class="form-group">
                        <label class="form-label">
                            District <span class="required">*</span>
                        </label>
                        <input type="text" class="form-input" name="district" required placeholder="Enter district">
                    </div>
                    <div class="form-group">
                        <label class="form-label">
                            State <span class="required">*</span>
                        </label>
                        <input type="text" class="form-input" name="state" value="Maharashtra" readonly>
                    </div>
                    <div class="form-group">
                        <label class="form-label">
                            Pin Code <span class="required">*</span>
                        </label>
                        <input type="number" class="form-input" name="pin_code" required placeholder="Enter 6-digit pin code">
                    </div>
                </div>
            </div>

            <!-- Identity Proof Section -->
            <div class="form-section">
                <div class="section-title">
                    <i class="fas fa-id-card"></i> Identity Proof
                </div>
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">
                            Select Document Type <span class="required">*</span>
                        </label>
                        <select class="form-select" name="identity_proof_type" required>
                            <option value="">Select Document</option>
                            <option value="Aadhar Card">Aadhar Card</option>
                            <option value="PAN Card">PAN Card</option>
                            <option value="Voter ID">Voter ID</option>
                            <option value="Passport">Passport</option>
                            <option value="Ration Card">Ration Card</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">
                            Document Number <span class="required">*</span>
                        </label>
                        <input type="text" class="form-input" name="id_document_no" required placeholder="Enter document number">
                    </div>
                    <div class="form-group full-width">
                        <label class="form-label">
                            Upload Document <span class="required">*</span>
                        </label>
                        <div class="file-upload" onclick="document.getElementById('id_document').click()">
                            <div class="file-upload-icon">
                                <i class="fas fa-cloud-upload-alt"></i>
                            </div>
                            <div class="file-upload-label">Click to upload identity proof document</div>
                            <div class="helper-text">Supported formats: JPG, JPEG, PNG (Max: 2MB)</div>
                            <input type="file" id="id_document" name="id_document" accept=".jpg,.jpeg,.png" required>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Age Proof Section -->
            <div class="form-section">
                <div class="section-title">
                    <i class="fas fa-calendar-alt"></i> Age Proof
                </div>
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">
                            Select Document Type <span class="required">*</span>
                        </label>
                        <select class="form-select" name="age_proof_type" required>
                            <option value="">Select Document</option>
                            <option value="Aadhar Card">Aadhar Card</option>
                            <option value="Birth Certificate">Birth Certificate</option>
                            <option value="School Leaving Certificate">School Leaving Certificate</option>
                            <option value="PAN Card">PAN Card</option>
                            <option value="Driving License">Driving License</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">
                            Document Number <span class="required">*</span>
                        </label>
                        <input type="text" class="form-input" name="age_document_no" required placeholder="Enter document number">
                    </div>
                    <div class="form-group full-width">
                        <label class="form-label">
                            Upload Document <span class="required">*</span>
                        </label>
                        <div class="file-upload" onclick="document.getElementById('age_document').click()">
                            <div class="file-upload-icon">
                                <i class="fas fa-cloud-upload-alt"></i>
                            </div>
                            <div class="file-upload-label">Click to upload age proof document</div>
                            <div class="helper-text">Supported formats: JPG, JPEG, PNG (Max: 2MB)</div>
                            <input type="file" id="age_document" name="age_document" accept=".jpg,.jpeg,.png" required>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Declaration Section -->
            <div class="form-section">
                <div class="section-title">
                    <i class="fas fa-check-circle"></i> Declaration
                </div>
                <div class="declaration">
                    <input type="checkbox" id="declaration" name="declaration" required>
                    <label for="declaration">
                        I hereby declare that the above information is true and correct to the best of my knowledge and belief. I understand that any false information may result in rejection of my application or legal action. <span class="required">*</span>
                    </label>
                </div>
            </div>

            <!-- Submit Section -->
            <div class="submit-section">
                <button type="submit" name="submit" class="submit-btn">
                    <i class="fas fa-paper-plane"></i> Submit Application
                </button>
            </div>
        </form>
    </div>

    <script>
        // File upload preview functionality
        function handleFileUpload(input, uploadArea) {
            const file = input.files[0];
            if (file) {
                const fileName = file.name;
                const fileSize = (file.size / 1024 / 1024).toFixed(2);
                
                if (fileSize > 2) {
                    alert('File size must be less than 2MB');
                    input.value = '';
                    return;
                }
                
                uploadArea.innerHTML = `
                    <div class="file-upload-icon">
                        <i class="fas fa-file-image"></i>
                    </div>
                    <div class="file-upload-label">${fileName}</div>
                    <div class="file-name">${fileSize} MB</div>
                `;
            }
        }

        // Add event listeners for file uploads
        document.getElementById('id_document').addEventListener('change', function() {
            handleFileUpload(this, this.parentElement);
        });

        document.getElementById('age_document').addEventListener('change', function() {
            handleFileUpload(this, this.parentElement);
        });
    </script>
  </body>
</html>
