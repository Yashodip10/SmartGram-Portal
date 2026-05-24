<?php
require_once '../includes/session.php';
include '../database/db.php';
require_once __DIR__ . './../certificate/include/vendor/autoload.php';

if(isset($_POST['death_submit'])){
$user_id=$_SESSION['username'];
$name=$_POST['name'];
$date_of_death=$_POST['date_of_death'];
$place_of_death=$_POST['place_of_death'];
$gender=$_POST['gender'];
$age=$_POST['age'];
$name_of_father=$_POST['name_of_father'];
$address_at_death=$_POST['address_at_death'];
$permanent_address=$_POST['permanent_address'];
$registration_no=$_POST['registration_no'];
$date_of_registration=$_POST['date_of_registration'];
$remarks='NILL';
$service_name='Death Certificate Request';

$sql = "SELECT token_no FROM death_certificates ORDER BY sr DESC LIMIT 1";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
$last_token_no=isset($row['token_no']) ? str_replace("Death", "", $row['token_no']):0;
$token_no = 'Death'. (int)$last_token_no + 1;

$target_dir = "../certificate/uploads/death/$user_id/";
$death_aadhar_path = $target_dir . "death_aadhar.jpg";

if (!file_exists($target_dir)) {
  mkdir($target_dir, 0777, true);
}
move_uploaded_file($_FILES["death_aadhar"]["tmp_name"], $death_aadhar_path);

// Store uploaded document in database with relative path
$relative_death_path = 'certificate/uploads/death/' . $user_id . '/death_aadhar.jpg';
$insert_doc = "INSERT INTO uploaded_documents (token_no, document_name, file_path) VALUES ('$token_no', 'Death Aadhaar', '$relative_death_path')";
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
            margin-top: 30px;
            margin-bottom: 30px;
            margin-left:30%;
        }
        .details {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }
        .details td {
            padding: 8px;
            border: none;
        }
        .label {
            font-weight: bold;
        }
            th{ width:30%; text-align:left;}
            td{ width:70%;
            }
            
.documents{
  width:100vw;
}
  .document{
  width:100%;
}
    </style>
</head>
<body>

    <div class='header'>
        Government of Maharashtra <br>
        Death Application
    </div>

    <div class='photos'>
        <img src='http://localhost/smartgram-portal/assets/user.jpg' alt='Deceased Photo'>
    </div>
    <hr/>

     <div class='section-title'>Deceased Details</div>
    <table class='details'>
        <tr><th>Name of Deceased:</th><td>[$name]</td></tr>
        <tr><th>Date of Death:</th><td>[$date_of_death]</td></tr>
        <tr><th>Place of Death:</th><td>[$place_of_death]</td></tr>
        <tr><th>Place of Death:</th><td>[$gender]</td></tr>
        <tr><th>Place of Death:</th><td>[$age]</td></tr>
    </table>

    <div class='section-title'>Family Details</div>
    <table class='details'>
        <tr><th>Father/Husband's Name:</th><td>[$name_of_father]</td></tr>
    </table>

    <div class='section-title'>Address Details</div>
    <table class='details'>
        <tr><th>Address at Time of Death:</th><td>[$address_at_death]</td></tr>
        <tr><th>Permanent Address:</th><td>[$permanent_address]</td></tr>
    </table>

    <div class='section-title'>Certificate Information</div>
    <table class='details'>
        <tr><th>Remarks:</th><td>[$remarks]</td></tr>
    </table>
    
    <table class='documents'>
     
     <tr class='document'><td><img src='$death_aadhar_path' alt='death_aadhar' ></img></td></tr>
     </table>
    ";
    $mpdf->WriteHTML($html);
    $pdfDir = __DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . 'certificate' . DIRECTORY_SEPARATOR . 'generated_forms' . DIRECTORY_SEPARATOR . 'death_form';
    if (!is_dir($pdfDir)) {
        mkdir($pdfDir, 0755, true);
    }
    $pdfFileName = $pdfDir . DIRECTORY_SEPARATOR . 'death_certificate_' . $token_no . '.pdf';
    $mpdf->Output($pdfFileName,'F');
    
    
    $application_form=$pdfFileName;
    
    
    $sql="INSERT INTO `death_certificates` (token_no, user_id, `name`, gender, date_of_death, place_of_death, father_or_husband_name, age, address_at_death, permanent_address, registration_no, registration_date, remarks, application_form,requested_date)
                                    VALUES ('$token_no','$user_id','$name','$gender','$date_of_death','$place_of_death','$name_of_father','$age','$address_at_death','$permanent_address','$registration_no','$date_of_registration','$remarks','$application_form',NOW())";
   
   $result=mysqli_query($conn,$sql);
    
    if (!$result) {
        die("Query Failed:1 " . mysqli_error($conn));
    }
    
    $sql2="INSERT INTO `document_requests` (user_id,service_name,token_no,requested_date,application_form)
    VALUES('$user_id','$service_name','$token_no',NOW(),'$application_form')";
    
    $result2 = mysqli_query($conn, $sql2);
    if (!$result) {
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
    <title>Death Certificate Application</title>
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
            <h1>Death Certificate Application</h1>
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
            <!-- SECTION 1: Deceased Details -->
            <div class="form-section">
                <h2 class="section-title">SECTION 1: Deceased Details</h2>
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Deceased Name <span class="required">*</span></label>
                        <input type="text" class="form-input" name="name" required>
                        <div class="helper-text">Enter the full name of the deceased</div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Date of Death <span class="required">*</span></label>
                        <input type="date" class="form-input" name="date_of_death" required>
                        <div class="helper-text">Select the exact date of death</div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Place of Death <span class="required">*</span></label>
                        <input type="text" class="form-input" name="place_of_death" required>
                        <div class="helper-text">Hospital, home, or location of death</div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Gender <span class="required">*</span></label>
                        <select class="form-select" name="gender" required>
                            <option value="">Select Gender</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                            <option value="Other">Other</option>
                        </select>
                        <div class="helper-text">Select the gender of the deceased</div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Age <span class="required">*</span></label>
                        <input type="text" class="form-input" name="age" required>
                        <div class="helper-text">Age at the time of death</div>
                    </div>
                </div>
            </div>

            <!-- SECTION 2: Family Information -->
            <div class="form-section">
                <h2 class="section-title">SECTION 2: Family Information</h2>
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Father/Husband Name <span class="required">*</span></label>
                        <input type="text" class="form-input" name="name_of_father" required>
                        <div class="helper-text">Name of father or husband</div>
                    </div>
                </div>
            </div>

            <!-- SECTION 3: Address Details -->
            <div class="form-section">
                <h2 class="section-title">SECTION 3: Address Details</h2>
                <div class="form-grid">
                    <div class="form-group full-width">
                        <label class="form-label">Address at Time of Death <span class="required">*</span></label>
                        <textarea class="form-textarea" name="address_at_death" rows="3" required></textarea>
                        <div class="helper-text">Complete address where death occurred</div>
                    </div>
                    <div class="form-group full-width">
                        <label class="form-label">Permanent Address <span class="required">*</span></label>
                        <textarea class="form-textarea" name="permanent_address" rows="3" required></textarea>
                        <div class="helper-text">Permanent residential address of the deceased</div>
                    </div>
                </div>
            </div>

            <!-- SECTION 4: Registration Details -->
            <div class="form-section">
                <h2 class="section-title">SECTION 4: Registration Details</h2>
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Registration Number</label>
                        <input type="text" class="form-input" name="registration_no">
                        <div class="helper-text">Death registration number (if available)</div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Date of Registration</label>
                        <input type="date" class="form-input" name="date_of_registration">
                        <div class="helper-text">Date when death was registered</div>
                    </div>
                </div>
            </div>

            <!-- SECTION 5: Document Upload -->
            <div class="form-section">
                <h2 class="section-title">SECTION 5: Document Upload</h2>
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Deceased Person's Aadhaar Card <span class="required">*</span></label>
                        <div class="file-upload" onclick="document.getElementById('death_aadhar').click()">
                            <div class="file-upload-icon">
                                <i class="fas fa-cloud-upload-alt"></i>
                            </div>
                            <div class="file-upload-label">Click to upload Aadhaar Card</div>
                            <div class="helper-text">Accepted formats: JPG, JPEG, PNG</div>
                            <div class="file-name" id="death-file-name"></div>
                        </div>
                        <input type="file" id="death_aadhar" name="death_aadhar" accept=".jpg,.jpeg,.png" required style="display: none;">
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
                <button type="submit" name="death_submit" class="submit-btn">Submit Application</button>
            </div>
        </form>
    </div>

    <script>
        // File upload display
        document.getElementById('death_aadhar').addEventListener('change', function(e) {
            const fileName = e.target.files[0] ? e.target.files[0].name : '';
            document.getElementById('death-file-name').textContent = fileName;
        });
    </script>
</body>
</html>
