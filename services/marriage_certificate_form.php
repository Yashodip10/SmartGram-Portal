<?php
require_once '../includes/session.php';
include '../database/db.php';
require_once __DIR__ . './../certificate/include/vendor/autoload.php';

if(isset($_GET['success'])){
    echo "<div style='
        background: #d1fae5;
        color: #065f46;
        padding: 15px;
        margin: 20px;
        border-radius: 8px;
        font-weight: bold;
        text-align:center;
    '>
    ✅ Application submitted successfully!
    </div>";
}

if(isset($_POST['marri_submit'])){
  $user_id=$_SESSION['username'];
  $husband_name=$_POST['husband_name'];
  $husband_village=$_POST['husband_village'];
  $husband_tal=$_POST['husband_tal'];
  $husband_dist=$_POST['husband_dist'];
  $husband_father_name=$_POST['husband_father_name'];

  $wife_name=$_POST['wife_name'];
  $wife_village=$_POST['wife_village'];
  $wife_tal=$_POST['wife_tal'];
  $wife_dist=$_POST['wife_dist'];
  $wife_father_name=$_POST['wife_father_name'];
  $date_of_marriage=$_POST['date_of_marriage'];
  $place_of_marriage=$_POST['place_of_marriage'];

  $service_name='Marriage Certificate Request';
  $sql = "SELECT token_no FROM marriage_certificates ORDER BY sr DESC LIMIT 1";
  $result = mysqli_query($conn, $sql);
  $row = mysqli_fetch_assoc($result);
  $last_token_no=isset($row['token_no']) ? str_replace("Marriage", "", $row['token_no']):0;
  $token_no = 'Marriage'. (int)$last_token_no + 1;

  $target_dir = "../certificate/uploads/marriage/$user_id/";
  $husband_photo_path = $target_dir . "husband.jpg";
  $wife_photo_path = $target_dir . "wife.jpg";

$husband_aadhar_path=$target_dir . "husband_aadhar.jpg";
$wife_aadhar_path=$target_dir . "wife_aadhar.jpg";

  if (!file_exists($target_dir)) {
    mkdir($target_dir, 0777, true);
}
  move_uploaded_file($_FILES["husband_photo"]["tmp_name"], $husband_photo_path);
  move_uploaded_file($_FILES["wife_photo"]["tmp_name"], $wife_photo_path);
  move_uploaded_file($_FILES["husband_aadhar"]["tmp_name"], $husband_aadhar_path);
  move_uploaded_file($_FILES["wife_aadhar"]["tmp_name"], $wife_aadhar_path);

  // Store uploaded documents in database with relative paths
  $relative_husband_photo = 'certificate/uploads/marriage/' . $user_id . '/husband.jpg';
  $relative_wife_photo = 'certificate/uploads/marriage/' . $user_id . '/wife.jpg';
  $relative_husband_aadhar = 'certificate/uploads/marriage/' . $user_id . '/husband_aadhar.jpg';
  $relative_wife_aadhar = 'certificate/uploads/marriage/' . $user_id . '/wife_aadhar.jpg';

  mysqli_query($conn, "INSERT INTO uploaded_documents (token_no, document_name, file_path) VALUES ('$token_no', 'Husband Photo', '$relative_husband_photo')") or die("Error: " . mysqli_error($conn));
  mysqli_query($conn, "INSERT INTO uploaded_documents (token_no, document_name, file_path) VALUES ('$token_no', 'Wife Photo', '$relative_wife_photo')") or die("Error: " . mysqli_error($conn));
  mysqli_query($conn, "INSERT INTO uploaded_documents (token_no, document_name, file_path) VALUES ('$token_no', 'Husband Aadhaar', '$relative_husband_aadhar')") or die("Error: " . mysqli_error($conn));
  mysqli_query($conn, "INSERT INTO uploaded_documents (token_no, document_name, file_path) VALUES ('$token_no', 'Wife Aadhaar', '$relative_wife_aadhar')") or die("Error: " . mysqli_error($conn));

  $mpdf = new \Mpdf\Mpdf();

$html ="  <style>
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
            margin: 0 auto;
            margin-bottom:50px;
        }
        .photos img {
            width: 100px;
            height: 120px;
            object-fit: cover;
            border: 1px solid black;
        }
        .section-title {
            font-size: 28px;
            font-weight: bold;
            text-decoration: underline;
            margin-bottom: 30px;
            padding-left:10%;
            text-align:center;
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
        width:30%;
            font-weight: bold;
        }
        
        .value{
        border-bottom:2px solid black;
        width:500px;
        }
        .bride ,.groom{
          height:140px;
          width:110px;
          border:1px solid black;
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
        Marriage Application
    </div>
    <hr/>
    <div class='photos'>
    <table class='details'>
        <tr>
        <td><img src='$husband_photo_path' alt='Bride Photo' class='bride' ></td>
       <td style='text-align:center;'> <div class='section-title'>Marriage Details</div></td>
        <td style=text-align:right;><img src='$wife_photo_path' alt='Groom Photo' class='groom'></td>
        </tr>
        </table>
    </div>

    <table class='details'>
        <tr><td class='label'>Date of Marriage:</td><td ><div class='value'>[$date_of_marriage]</div></td></tr>
        <tr><td class='label'>Place of Marriage:</td><td ><div class='value'>[$place_of_marriage]</div></td></tr>
    </table>

    <div class='section-title'>Groom's Details</div>
    <table class='details'>
        <tr><td class='label'>Full Name:</td><td><div class='value'>[$husband_name]</div></td></tr>
        <tr><td class='label'>Father's Name:</td><td><div class='value'>[$husband_father_name]</div></td></tr>
        <tr><td class='label'>Village/Town/City:</td><td><div class='value'>[$husband_village]</div></td></tr>
        <tr><td class='label'>Taluka:</td><td><div class='value'>[$husband_tal]</div></td></tr>
        <tr><td class='label'>District:</td><td><div class='value'>[$husband_dist]</div></td></tr>
    </table>

    <div class='section-title'>Bride's Details</div>
    <table class='details'>
        <tr><td class='label'>Full Name:</td><td><div class='value'>[ $wife_name]</div></td></tr>
        <tr><td class='label'>Father's Name:</td><td><div class='value'>[$wife_father_name]</div></td></tr>
        <tr><td class='label'>Village/Town/City:</td><td><div class='value'>[$wife_village]</div></td></tr>
        <tr><td class='label'>Taluka:</td><td><div class='value'>[$wife_tal]</div></td></tr>
        <tr><td class='label'>District:</td><td><div class='value'>[$wife_dist]</div></td></tr>
    </table>
     <table class='documents'>
     
     <tr class='document'><td><img src='$husband_aadhar_path' alt='wife_adhar' ></img></td></tr>
     <tr class='document'><td><img src='$wife_aadhar_path' alt='wife_adhar'></img></td></tr>
     </table>
    ";

$mpdf->WriteHTML($html);
$pdfDir = __DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . 'certificate' . DIRECTORY_SEPARATOR . 'generated_forms' . DIRECTORY_SEPARATOR . 'marriage_forms';
if (!is_dir($pdfDir)) {
    mkdir($pdfDir, 0755, true);
}
$pdfFileName = $pdfDir . DIRECTORY_SEPARATOR . 'marriage_form_' . $token_no . '.pdf';
$mpdf->Output($pdfFileName,'F');

$application_form=$pdfFileName;

  $sql="INSERT INTO `marriage_certificates` (husband_name,husband_village,husband_tal,husband_dist,husband_father_name,wife_name,wife_village,wife_tal,wife_dist,wife_father_name,solemnized_date,place,husband_image,wife_image,requested_date,token_no,user_id,application_form)
  VALUES('$husband_name','$husband_village','$husband_tal','$husband_dist','$husband_father_name','$wife_name','$wife_village','$wife_tal','$wife_dist','$wife_father_name','$date_of_marriage','$place_of_marriage','$husband_photo_path','$wife_photo_path' ,NOW(),'$token_no','$user_id','$application_form')";

$result=mysqli_query($conn,$sql);

$sql2="INSERT INTO `document_requests` (user_id,service_name,token_no,requested_date,application_form)
VALUES('$user_id','$service_name','$token_no',NOW(),'$application_form')";

$result2=mysqli_query($conn,$sql2);
if($result && $result2){
  header('Location: view_application.php?id=' . urlencode($token_no) . '&success=1');
  exit;
}
else{
  echo "not";
}
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Marriage Certificate Application</title>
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
            <h1>Marriage Certificate Application</h1>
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
            <!-- SECTION 1: Groom Details -->
            <div class="form-section">
                <h2 class="section-title">SECTION 1: Groom Details</h2>
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Groom Name <span class="required">*</span></label>
                        <input type="text" class="form-input" name="husband_name" required>
                        <div class="helper-text">Enter the full name of the groom</div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Father's Name <span class="required">*</span></label>
                        <input type="text" class="form-input" name="husband_father_name" required>
                        <div class="helper-text">Enter groom's father's full name</div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Village/Town/City <span class="required">*</span></label>
                        <input type="text" class="form-input" name="husband_village" required>
                        <div class="helper-text">Enter the village, town, or city name</div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Taluka <span class="required">*</span></label>
                        <input type="text" class="form-input" name="husband_tal" required>
                        <div class="helper-text">Enter the taluka name</div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">District <span class="required">*</span></label>
                        <input type="text" class="form-input" name="husband_dist" required>
                        <div class="helper-text">Enter the district name</div>
                    </div>
                </div>
            </div>

            <!-- SECTION 2: Bride Details -->
            <div class="form-section">
                <h2 class="section-title">SECTION 2: Bride Details</h2>
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Bride Name <span class="required">*</span></label>
                        <input type="text" class="form-input" name="wife_name" required>
                        <div class="helper-text">Enter the full name of the bride</div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Father's Name <span class="required">*</span></label>
                        <input type="text" class="form-input" name="wife_father_name" required>
                        <div class="helper-text">Enter bride's father's full name</div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Village/Town/City <span class="required">*</span></label>
                        <input type="text" class="form-input" name="wife_village" required>
                        <div class="helper-text">Enter the village, town, or city name</div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Taluka <span class="required">*</span></label>
                        <input type="text" class="form-input" name="wife_tal" required>
                        <div class="helper-text">Enter the taluka name</div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">District <span class="required">*</span></label>
                        <input type="text" class="form-input" name="wife_dist" required>
                        <div class="helper-text">Enter the district name</div>
                    </div>
                </div>
            </div>

            <!-- SECTION 3: Marriage Details -->
            <div class="form-section">
                <h2 class="section-title">SECTION 3: Marriage Details</h2>
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Marriage Date <span class="required">*</span></label>
                        <input type="date" class="form-input" name="date_of_marriage" required>
                        <div class="helper-text">Select the exact date of marriage</div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Marriage Place <span class="required">*</span></label>
                        <input type="text" class="form-input" name="place_of_marriage" required>
                        <div class="helper-text">Venue or location of marriage ceremony</div>
                    </div>
                </div>
            </div>

            <!-- SECTION 4: Document Upload -->
            <div class="form-section">
                <h2 class="section-title">SECTION 4: Document Upload</h2>
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Groom's Photo <span class="required">*</span></label>
                        <div class="file-upload" onclick="document.getElementById('husband_photo').click()">
                            <div class="file-upload-icon">
                                <i class="fas fa-camera"></i>
                            </div>
                            <div class="file-upload-label">Click to upload Groom's Photo</div>
                            <div class="helper-text">Accepted formats: JPG, JPEG, PNG</div>
                            <div class="file-name" id="groom-photo-name"></div>
                        </div>
                        <input type="file" id="husband_photo" name="husband_photo" accept=".jpg,.jpeg,.png" required style="display: none;">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Bride's Photo <span class="required">*</span></label>
                        <div class="file-upload" onclick="document.getElementById('wife_photo').click()">
                            <div class="file-upload-icon">
                                <i class="fas fa-camera"></i>
                            </div>
                            <div class="file-upload-label">Click to upload Bride's Photo</div>
                            <div class="helper-text">Accepted formats: JPG, JPEG, PNG</div>
                            <div class="file-name" id="bride-photo-name"></div>
                        </div>
                        <input type="file" id="wife_photo" name="wife_photo" accept=".jpg,.jpeg,.png" required style="display: none;">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Groom's Aadhaar Card <span class="required">*</span></label>
                        <div class="file-upload" onclick="document.getElementById('husband_aadhar').click()">
                            <div class="file-upload-icon">
                                <i class="fas fa-id-card"></i>
                            </div>
                            <div class="file-upload-label">Click to upload Groom's Aadhaar</div>
                            <div class="helper-text">Accepted formats: JPG, JPEG, PNG</div>
                            <div class="file-name" id="groom-aadhar-name"></div>
                        </div>
                        <input type="file" id="husband_aadhar" name="husband_aadhar" accept=".jpg,.jpeg,.png" required style="display: none;">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Bride's Aadhaar Card <span class="required">*</span></label>
                        <div class="file-upload" onclick="document.getElementById('wife_aadhar').click()">
                            <div class="file-upload-icon">
                                <i class="fas fa-id-card"></i>
                            </div>
                            <div class="file-upload-label">Click to upload Bride's Aadhaar</div>
                            <div class="helper-text">Accepted formats: JPG, JPEG, PNG</div>
                            <div class="file-name" id="bride-aadhar-name"></div>
                        </div>
                        <input type="file" id="wife_aadhar" name="wife_aadhar" accept=".jpg,.jpeg,.png" required style="display: none;">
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
                <button type="submit" name="marri_submit" class="submit-btn">Submit Application</button>
            </div>
        </form>
    </div>

    <script>
        // File upload display
        document.getElementById('husband_photo').addEventListener('change', function(e) {
            const fileName = e.target.files[0] ? e.target.files[0].name : '';
            document.getElementById('groom-photo-name').textContent = fileName;
        });

        document.getElementById('wife_photo').addEventListener('change', function(e) {
            const fileName = e.target.files[0] ? e.target.files[0].name : '';
            document.getElementById('bride-photo-name').textContent = fileName;
        });

        document.getElementById('husband_aadhar').addEventListener('change', function(e) {
            const fileName = e.target.files[0] ? e.target.files[0].name : '';
            document.getElementById('groom-aadhar-name').textContent = fileName;
        });

        document.getElementById('wife_aadhar').addEventListener('change', function(e) {
            const fileName = e.target.files[0] ? e.target.files[0].name : '';
            document.getElementById('bride-aadhar-name').textContent = fileName;
        });
    </script>
  </body>
</html>
