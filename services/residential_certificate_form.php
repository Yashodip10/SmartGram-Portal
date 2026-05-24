<?php
require_once '../includes/session.php';
include '../database/db.php';
require_once __DIR__ . './../certificate/include/vendor/autoload.php';

if(isset($_POST['residential_submit'])){
    $user_id=$_SESSION['username'];
    $grampanchayat_office = $_POST['grampanchayat_office'];
    $taluka = $_POST['taluka'];
    $district = $_POST['district'];
    $request_date =$_POST['request_date'];
    $full_name = $_POST['full_name'];
    $aadhaar_number = $_POST['aadhaar_number'];
    $village = $_POST['village'];
    $residence_taluka = $_POST['residence_taluka'];
    $residence_district = $_POST['residence_district'];
    $full_address =$_POST['full_address'];
    $pin_code = $_POST['pin_code'];
    $residency_status = $_POST['residency_status'];
    $proof_document_type =$_POST['proof_document_type'];
    $service_name='Residential cerificate Request';
    // $file_path =$_POST['proof_document_path'];

    
    $sql = "SELECT token_no FROM residential_certificates ORDER BY sr DESC LIMIT 1";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);
    $last_token_no=isset($row['token_no']) ? str_replace("Residential", "", $row['token_no']):0;
    $token_no = 'Residential'. (int)$last_token_no + 1;
    
    $target_dir = "../certificate/uploads/residential/$user_id/";
    $file_path= $target_dir . "document.jpg";
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
      move_uploaded_file($_FILES["Document_photo"]["tmp_name"], $file_path);

      // Store uploaded document in database with relative path
      $relative_file_path = 'certificate/uploads/residential/' . $user_id . '/document.jpg';
      $insert_doc = "INSERT INTO uploaded_documents (token_no, document_name, file_path) VALUES ('$token_no', 'Proof Document', '$relative_file_path')";
      if (!mysqli_query($conn, $insert_doc)) {
          echo "Error storing document: " . mysqli_error($conn);
      }

      $mpdf = new \Mpdf\Mpdf();

      $html="
      <style>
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

  
  <hr/>

    <div class='section-title'>Grampanchayat Office Details</div>
    <table class='details'>
        <tr><th>Grampanchayat Office:</th><td>[$grampanchayat_office]</td></tr>
        <tr><th>Taluka:</th><td>[$taluka]</td></tr>
        <tr><th>District:</th><td>[$district]</td></tr>
    </table>

    <div class='section-title'>Applicant Details</div>
    <table class='details'>
        <tr><th>Full Name:</th><td>[$full_name]</td></tr>
        <tr><th>Aadhaar Card Number:</th><td>[$aadhaar_number]</td></tr>
    </table>

    <div class='section-title'>Residential Address</div>
    <table class='details'>
        <tr><th>Village:</th><td>[$village]</td></tr>
        <tr><th>Taluka:</th><td>[$residence_taluka]</td></tr>
        <tr><th>District:</th><td>[$residence_taluka]</td></tr>
        <tr><th>Full Address:</th><td>[$full_address]</td></tr>
        <tr><th>Pin Code:</th><td>[$pin_code]</td></tr>
    </table>

    <div class='section-title'>Residency Status</div>
    <table class='details'>
        <tr><th>Resident Type:</th><td>[$residency_status]</td></tr>
    </table>

    <div class='section-title'>Proof of Residency</div>
    <table class='details'>
        <tr><th>Document Type:</th><td>[$proof_document_type]</td></tr>
    </table>

    <table class='documents'>
     
     <tr class='document'><td><img src='$file_path' alt='death_aadhar' ></img></td></tr>
     </table>
";

$mpdf->WriteHTML($html);
$pdfDir = __DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . 'certificate' . DIRECTORY_SEPARATOR . 'generated_forms' . DIRECTORY_SEPARATOR . 'residential_forms';
if (!is_dir($pdfDir)) {
    mkdir($pdfDir, 0755, true);
}
$pdfFileName = $pdfDir . DIRECTORY_SEPARATOR . 'residential_form_' . $token_no . '.pdf';
$mpdf->Output($pdfFileName, 'F');

$application_form=$pdfFileName;


$sql="INSERT INTO `residential_certificates` (`token_no`, `user_id`, `grampanchayat_office`, `taluka`, `district`, `request_date`, `full_name`, `aadhaar_number`, `village`, `residence_taluka`, `residence_district`, `full_address`, `pin_code`, `residency_status`, `proof_document_type`, `proof_document_path`,`application_form`) 
VALUES ('$token_no', '$user_id', '$grampanchayat_office', '$taluka', '$district', '$request_date', '$full_name', '$aadhaar_number', '$village', '$residence_taluka', '$residence_district', '$full_address', '$pin_code', '$residency_status', '$proof_document_type', '$file_path','$application_form')";
$result=mysqli_query($conn,$sql);
if($result){
    
}
else{
  echo "Error inserting into document_requests: " . mysqli_error($conn);
   
}
$sql2="INSERT INTO `document_requests` (user_id,service_name,token_no,requested_date,application_form)
VALUES('$user_id','$service_name','$token_no',NOW(),'$application_form')";
$result2=mysqli_query($conn,$sql2);
if($result2){
}
else{
    
}
if($result && $result2){
  header('Location: view_application.php?id=' . urlencode($token_no));
  exit;
} else {
echo "not" ;
}
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Residential Certificate Application</title>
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
            <h1>Residential Certificate Application</h1>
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
            <!-- SECTION 1: Office Details -->
            <div class="form-section">
                <h2 class="section-title">SECTION 1: Grampanchayat Office Details</h2>
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Grampanchayat Office <span class="required">*</span></label>
                        <input type="text" class="form-input" name="grampanchayat_office" required>
                        <div class="helper-text">Enter the grampanchayat office name</div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Taluka <span class="required">*</span></label>
                        <input type="text" class="form-input" name="taluka" required>
                        <div class="helper-text">Enter the taluka name</div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">District <span class="required">*</span></label>
                        <input type="text" class="form-input" name="district" required>
                        <div class="helper-text">Enter the district name</div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Request Date <span class="required">*</span></label>
                        <input type="date" class="form-input" name="request_date" required>
                        <div class="helper-text">Select the date of application</div>
                    </div>
                </div>
            </div>

            <!-- SECTION 2: Applicant Details -->
            <div class="form-section">
                <h2 class="section-title">SECTION 2: Applicant's Personal Details</h2>
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Full Name <span class="required">*</span></label>
                        <input type="text" class="form-input" name="full_name" required>
                        <div class="helper-text">Enter your complete full name</div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Aadhaar Card Number <span class="required">*</span></label>
                        <input type="number" class="form-input" name="aadhaar_number" required>
                        <div class="helper-text">Enter 12-digit Aadhaar number</div>
                    </div>
                </div>
            </div>

            <!-- SECTION 3: Residential Address -->
            <div class="form-section">
                <h2 class="section-title">SECTION 3: Residential Address</h2>
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Village <span class="required">*</span></label>
                        <input type="text" class="form-input" name="village" required>
                        <div class="helper-text">Enter the village name</div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Taluka <span class="required">*</span></label>
                        <input type="text" class="form-input" name="residence_taluka" required>
                        <div class="helper-text">Enter the taluka of residence</div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">District <span class="required">*</span></label>
                        <input type="text" class="form-input" name="residence_district" required>
                        <div class="helper-text">Enter the district of residence</div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Pin Code <span class="required">*</span></label>
                        <input type="number" class="form-input" name="pin_code" required>
                        <div class="helper-text">Enter 6-digit pin code</div>
                    </div>
                    <div class="form-group full-width">
                        <label class="form-label">Full Address <span class="required">*</span></label>
                        <textarea class="form-textarea" name="full_address" required placeholder="Enter complete address including house number, street, landmark"></textarea>
                        <div class="helper-text">Provide complete residential address</div>
                    </div>
                </div>
            </div>

            <!-- SECTION 4: Residency Information -->
            <div class="form-section">
                <h2 class="section-title">SECTION 4: Residency Information</h2>
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Residency Status <span class="required">*</span></label>
                        <select class="form-select" name="residency_status" required>
                            <option value="">Select Status</option>
                            <option value="Permanent">Permanent Resident</option>
                            <option value="Temporary">Temporary Resident</option>
                        </select>
                        <div class="helper-text">Select your residency type</div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Proof Document Type <span class="required">*</span></label>
                        <select class="form-select" name="proof_document_type" required>
                            <option value="">Select Document</option>
                            <option value="Ration Card">Ration Card</option>
                            <option value="Aadhar Card">Aadhaar Card</option>
                            <option value="Electricity Bill">Electricity Bill</option>
                            <option value="Water Bill">Water Bill</option>
                            <option value="Voter ID">Voter ID</option>
                        </select>
                        <div class="helper-text">Choose the document you want to submit as proof</div>
                    </div>
                </div>
            </div>

            <!-- SECTION 5: Document Upload -->
            <div class="form-section">
                <h2 class="section-title">SECTION 5: Document Upload</h2>
                <div class="form-grid">
                    <div class="form-group full-width">
                        <label class="form-label">Upload Proof Document <span class="required">*</span></label>
                        <div class="file-upload" onclick="document.getElementById('document_photo').click()">
                            <div class="file-upload-icon">
                                <i class="fas fa-file-image"></i>
                            </div>
                            <div class="file-upload-label">Click to upload Proof Document</div>
                            <div class="helper-text">Accepted formats: JPG, JPEG, PNG</div>
                            <div class="file-name" id="document-name"></div>
                        </div>
                        <input type="file" id="document_photo" name="Document_photo" accept=".jpg,.jpeg,.png" required style="display: none;">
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
                <button type="submit" name="residential_submit" class="submit-btn">Submit Application</button>
            </div>
        </form>
    </div>

    <script>
        // File upload display
        document.getElementById('document_photo').addEventListener('change', function(e) {
            const fileName = e.target.files[0] ? e.target.files[0].name : '';
            document.getElementById('document-name').textContent = fileName;
        });
    </script>
  </body>
</html>
