<?php
require '../database/db.php';
require_once __DIR__ . '/include/vendor/autoload.php';

if(isset($_GET['key']) && $_GET['key']=='Residential Pendings'){
    $sql = "SELECT * FROM residential_certificates WHERE status='pending'";
    $result = mysqli_query($conn, $sql);
    
    if (isset($_POST['approved']) && isset($_POST['token_no'])) {
        $token_no = $_POST['token_no'];
        $user_id = $_POST['user_id'];
        $sql = "UPDATE residential_certificates SET status='approved' WHERE token_no='$token_no'";
        $updateResult = mysqli_query($conn, $sql);
        
        if ($updateResult) {
            $sql = "SELECT * FROM residential_certificates WHERE status='approved' AND user_id='$user_id' AND token_no='$token_no'";
            $result = mysqli_query($conn, $sql);
            
            $row = mysqli_fetch_assoc($result);
            $token_no = $row['token_no'];
            $user_id = $row['user_id'];
            $full_name = $row['full_name'];
            $aadhaar_number = $row['aadhaar_number'];
            $grampanchayat_office = $row['grampanchayat_office'];
            $full_address = $row['full_address'];
            $village = $row['village'];
            $residence_taluka = $row['residence_taluka'];
            $residence_district = $row['residence_district'];
            $pin_code = $row['pin_code'];
            $residency_status = $row['residency_status'];
            $proof_document_type = $row['proof_document_type'];
            $request_date = $row['request_date'];
            
            date_default_timezone_set('Asia/Kolkata');
            $issue_date = date('Y-m-d H:i:s');
            
            $mpdf = new \Mpdf\Mpdf();
            
            $html = "
<style>
* { margin: 0; padding: 0; box-sizing: border-box; }
body { font-family: 'Segoe UI', Arial, sans-serif; background: white; }

.certificate { border: 3px solid #000; padding: 30px; background: white; }

.cert-header { 
    text-align: center; 
    border-bottom: 2px solid #000; 
    padding-bottom: 20px; 
    margin-bottom: 25px; 
    display: flex; 
    justify-content: space-between; 
    align-items: flex-start; 
}

.gov-logo { width: 60px; height: 60px; text-align: center; }
.gov-logo img { width: 100%; height: 100%; }

.cert-title-section { flex: 1; text-align: center; padding: 0 20px; }

.cert-title-section .govt-text { font-size: 12px; font-weight: 600; letter-spacing: 0.5px; margin-bottom: 5px; }
.cert-title-section .dept-text { font-size: 11px; margin-bottom: 8px; }
.cert-title-section h1 { font-size: 26px; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; }

.cert-seal { width: 60px; height: 60px; text-align: center; border: 2px solid #000; border-radius: 50%; display: flex; align-items: center; justify-content: center; }
.cert-seal img { width: 100%; height: 100%; }

.cert-meta { text-align: center; font-size: 11px; margin-bottom: 15px; padding: 10px 0; background: #f5f5f5; }

.section { margin-bottom: 20px; }

.section-title { font-size: 13px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; background: #0f172a; color: white; padding: 8px 12px; margin-bottom: 12px; border-radius: 3px; }

.field-row { display: table; width: 100%; margin-bottom: 10px; }

.field { display: table-cell; width: 50%; padding: 8px 12px; border-bottom: 1px solid #ddd; }

.field.full { width: 100%; }

.field-label { font-weight: 700; font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 4px; }

.field-value { font-size: 12px; color: #333; }

.footer-section { margin-top: 30px; border-top: 2px solid #000; padding-top: 20px; }

.signature-area { display: table; width: 100%; margin-top: 20px; }

.signature-block { display: table-cell; width: 33.33%; text-align: center; }

.signature-line { border-top: 1px solid #000; padding-top: 5px; font-size: 10px; margin-top: 40px; }

.disclaimer { font-size: 9px; color: #666; text-align: center; margin-top: 20px; padding: 10px; border-top: 1px solid #ddd; font-style: italic; }
</style>

<div class='certificate'>
    <div class='cert-header'>
        <div class='gov-logo'><img src='../certificate/assets/ashok.jpeg' alt='GOV Logo'/></div>
        <div class='cert-title-section'>
            <div class='govt-text'>GOVERNMENT OF MAHARASHTRA</div>
            <div class='dept-text'>Grampanchayat Office</div>
            <h1>Residential Certificate</h1>
        </div>
        <div class='cert-seal'><img src='../certificate/assets/stamp.jpg' alt='Seal'/></div>
    </div>

    <div class='cert-meta'>
        Token No: <strong>$token_no</strong> | Issued: <strong>$issue_date</strong>
    </div>

    <div class='section'>
        <div class='section-title'>Applicant Information</div>
        <div class='field-row'>
            <div class='field'>
                <div class='field-label'>Full Name</div>
                <div class='field-value'>$full_name</div>
            </div>
            <div class='field'>
                <div class='field-label'>Aadhaar Number</div>
                <div class='field-value'>$aadhaar_number</div>
            </div>
        </div>
    </div>

    <div class='section'>
        <div class='section-title'>Grampanchayat Information</div>
        <div class='field-row'>
            <div class='field'>
                <div class='field-label'>Grampanchayat Office</div>
                <div class='field-value'>$grampanchayat_office</div>
            </div>
            <div class='field'>
                <div class='field-label'>Residency Status</div>
                <div class='field-value'>$residency_status</div>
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
                <div class='field-value'>$village</div>
            </div>
            <div class='field'>
                <div class='field-label'>Taluka</div>
                <div class='field-value'>$residence_taluka</div>
            </div>
        </div>
        <div class='field-row'>
            <div class='field'>
                <div class='field-label'>District</div>
                <div class='field-value'>$residence_district</div>
            </div>
            <div class='field'>
                <div class='field-label'>Pin Code</div>
                <div class='field-value'>$pin_code</div>
            </div>
        </div>
    </div>

    <div class='section'>
        <div class='section-title'>Proof Information</div>
        <div class='field-row'>
            <div class='field'>
                <div class='field-label'>Proof Document Type</div>
                <div class='field-value'>$proof_document_type</div>
            </div>
        </div>
    </div>

    <div class='footer-section'>
        <div class='signature-area'>
            <div class='signature-block'>
                <img src='../certificate/assets/sign.jpg' alt='Signature' style='width: 60px; height: 60px;'/>
                <div class='signature-line'>Authorized Officer Signature</div>
            </div>
            <div class='signature-block'>
                <img src='../certificate/assets/stamp.jpg' alt='Seal' style='width: 60px; height: 60px;'/>
                <div class='signature-line'>Official Seal</div>
            </div>
            <div class='signature-block'>
                <div class='signature-line'>$issue_date</div>
            </div>
        </div>
        <div class='disclaimer'>This is a computer-generated certificate issued by the Government Portal.</div>
    </div>
</div>
";
            
            $mpdf->WriteHTML($html);
            
            $pdfDir = __DIR__ . DIRECTORY_SEPARATOR . 'generated_certificates' . DIRECTORY_SEPARATOR . 'residential_certificates';
            if (!is_dir($pdfDir)) {
                mkdir($pdfDir, 0755, true);
            }
            
            $pdfFileName = $pdfDir . DIRECTORY_SEPARATOR . 'residential_certificate_' . $token_no . '.pdf';
            $mpdf->Output($pdfFileName, 'F');
            
            $relativePath = '/smartgram-portal/certificate/generated_certificates/residential_certificates/residential_certificate_' . $token_no . '.pdf';
            $updateQuery = "UPDATE document_requests SET pdf_file_path='$relativePath', status='approved' WHERE user_id='$user_id' AND token_no='$token_no'";
            mysqli_query($conn, $updateQuery);
            
            $updateQuery = "UPDATE residential_certificates SET issue_date='$issue_date', status='approved', pdf_file_path='$relativePath' WHERE user_id='$user_id' AND token_no='$token_no'";
            mysqli_query($conn, $updateQuery);
            
            echo "<script>window.location.href = 'admin.php?key=Residential+Pendings';</script>";
        }
    }
}

if (isset($_POST['rejected']) && isset($_POST['token_no'])) {
    $token_no = $_POST['token_no'];
    mysqli_query($conn, "UPDATE residential_certificates SET status='rejected' WHERE token_no='$token_no'");
    mysqli_query($conn, "UPDATE document_requests SET status='rejected' WHERE token_no='$token_no'");
    echo "<script>window.location.href = 'admin.php?key=Residential+Pendings';</script>";
}
<style>
* { margin: 0; padding: 0; box-sizing: border-box; }
body { font-family: 'Segoe UI', Arial, sans-serif; background: white; }

.certificate {
    border: 3px solid #000;
    padding: 30px;
    background: white;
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

.gov-logo { width: 60px; height: 60px; text-align: center; font-size: 32px; }

.cert-title-section { flex: 1; text-align: center; padding: 0 20px; }
.cert-title-section .govt-text { font-size: 12px; font-weight: 600; letter-spacing: 0.5px; margin-bottom: 5px; }
.cert-title-section .dept-text { font-size: 11px; margin-bottom: 8px; }
.cert-title-section h1 { font-size: 26px; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; }

.cert-seal { width: 60px; height: 60px; text-align: center; font-size: 24px; border: 2px solid #000; border-radius: 50%; display: flex; align-items: center; justify-content: center; }

.cert-meta { text-align: center; font-size: 11px; margin-bottom: 15px; padding: 10px 0; background: #f5f5f5; }

.section { margin-bottom: 20px; }

.section-title { font-size: 13px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; background: #0f172a; color: white; padding: 8px 12px; margin-bottom: 12px; border-radius: 3px; }

.field-row { display: table; width: 100%; margin-bottom: 10px; }

.field { display: table-cell; width: 50%; padding: 8px 12px; border-bottom: 1px solid #ddd; }

.field.full { width: 100%; }

.field-label { font-weight: 700; font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 4px; }

.field-value { font-size: 12px; color: #333; }

.footer-section { margin-top: 30px; border-top: 2px solid #000; padding-top: 20px; }

.signature-area { display: table; width: 100%; margin-top: 20px; }

.signature-block { display: table-cell; width: 33.33%; text-align: center; }

.signature-line { border-top: 1px solid #000; padding-top: 5px; font-size: 10px; margin-top: 40px; }

.disclaimer { font-size: 9px; color: #666; text-align: center; margin-top: 20px; padding: 10px; border-top: 1px solid #ddd; font-style: italic; }
</style>

<div class='certificate'>
    <div class='cert-header'>
        <div class='gov-logo'>🏛️</div>
        <div class='cert-title-section'>
            <div class='govt-text'>GOVERNMENT OF MAHARASHTRA</div>
            <div class='dept-text'>Grampanchayat Office</div>
            <h1>No Objection Certificate</h1>
        </div>
        <div class='cert-seal'>📜</div>
    </div>

    <div class='cert-meta'>
        Token No: <strong>$token_no</strong> | Date of Birth: <strong>$date_of_birth</strong>
    </div>

    <div class='section'>
        <div class='section-title'>Applicant Information</div>
        <div class='field-row'>
            <div class='field'>
                <div class='field-label'>Full Name</div>
                <div class='field-value'>$full_name</div>
            </div>
            <div class='field'>
                <div class='field-label'>Father/Husband Name</div>
                <div class='field-value'>$father_husband_name</div>
            </div>
        </div>
        <div class='field-row'>
            <div class='field'>
                <div class='field-label'>Date of Birth</div>
                <div class='field-value'>$date_of_birth</div>
            </div>
            <div class='field'>
                <div class='field-label'>Gender</div>
                <div class='field-value'>$gender</div>
            </div>
        </div>
    </div>

    <div class='section'>
        <div class='section-title'>Address Information</div>
        <div class='field-row full'>
            <div class='field full'>
                <div class='field-label'>Full Address</div>
                <div class='field-value'>$full_address</div>
            </div>
        </div>
        <div class='field-row'>
            <div class='field'>
                <div class='field-label'>Village</div>
                <div class='field-value'>$village</div>
            </div>
            <div class='field'>
                <div class='field-label'>District</div>
                <div class='field-value'>$district</div>
            </div>
        </div>
        <div class='field-row'>
            <div class='field'>
                <div class='field-label'>State</div>
                <div class='field-value'>$state</div>
            </div>
            <div class='field'>
                <div class='field-label'>Pin Code</div>
                <div class='field-value'>$pin_code</div>
            </div>
        </div>
    </div>

    <div class='section'>
        <div class='section-title'>Purpose of Certificate</div>
        <div class='field-row full'>
            <div class='field full'>
                <div class='field-label'>Purpose</div>
                <div class='field-value'>$purpose</div>
            </div>
        </div>
        <div class='field-row full'>
            <div class='field full'>
                <div class='field-label'>Purpose Details</div>
                <div class='field-value'>$purpose_details</div>
            </div>
        </div>
        <div class='field-row'>
            <div class='field'>
                <div class='field-label'>Identity Proof Type</div>
                <div class='field-value'>$identity_proof_type</div>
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
        <div class='disclaimer'>This is a computer-generated certificate issued by the Government Portal.</div>
    </div>
</div>
";<?php
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Residential Certificates</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        .container { width: 95%; height: 85%; overflow-y: scroll; border-bottom: 2px solid black; }
    </style>
</head>
<body>
<div class="container">
    <?php
    if(isset($_GET['key']) && $_GET['key']=='Residential Pendings'){
        $sql = "SELECT * FROM residential_certificates WHERE status='pending'";
        $result = mysqli_query($conn, $sql);
        echo "
        <div class='residential-content'>
            <table class='table table-bordered'>
                <tr class='table-dark'>
                    <th>Sr</th>
                    <th>Name</th>
                    <th>Village</th>
                    <th>Aadhar No</th>
                    <th>Token No</th>
                    <th>Review</th>
                </tr>";
        while ($row = mysqli_fetch_assoc($result)) {
            echo "
            <tr>
                <td>{$row['sr']}</td>
                <td>{$row['full_name']}</td>
                <td>{$row['village']}</td>
                <td>{$row['aadhaar_number']}</td>
                <td>{$row['token_no']}</td>
                <td><a href='../view_application.php?token_no={$row['token_no']}' class='btn btn-primary'>Review</a></td>
            </tr>";
        }
        echo "</table></div>";
    }
    elseif(isset($_GET['key']) && $_GET['key']=='Residential Approved'){
        $sql = "SELECT * FROM residential_certificates WHERE status='approved' ORDER BY sr DESC";
        $result = mysqli_query($conn, $sql);
        echo "
        <div class='residential-content'>
            <table class='table table-bordered'>
                <tr class='table-dark'>
                    <th>Sr</th>
                    <th>Name</th>
                    <th>Village</th>
                    <th>Aadhar No</th>
                    <th>Token No</th>
                    <th>Requested Date</th>
                    <th>Action</th>
                </tr>";
        while ($row = mysqli_fetch_assoc($result)) {
            $baseUrl = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'];
            $pdf_url = $baseUrl . $row['pdf_file_path'];
            echo "
            <tr>
                <td>{$row['sr']}</td>
                <td>{$row['full_name']}</td>
                <td>{$row['village']}</td>
                <td>{$row['aadhaar_number']}</td>
                <td>{$row['token_no']}</td>
                <td>{$row['request_date']}</td>
                <td><a href='$pdf_url' class='download-btn-enabled'>Open</a></td>
            </tr>";
        }
        echo "</table></div>";
    }
    elseif(isset($_GET['key']) && $_GET['key']=='Residential Rejected'){
        $sql = "SELECT * FROM residential_certificates WHERE status='rejected'";
        $result = mysqli_query($conn, $sql);
        echo "
        <div class='residential-content'>
            <table class='table table-bordered'>
                <tr class='table-dark'>
                    <th>Sr</th>
                    <th>Name</th>
                    <th>Village</th>
                    <th>Aadhar No</th>
                    <th>Requested Date</th>
                    <th>Action</th>
                </tr>";
        while ($row = mysqli_fetch_assoc($result)) {
            echo "
            <tr>
                <td>{$row['sr']}</td>
                <td>{$row['full_name']}</td>
                <td>{$row['village']}</td>
                <td>{$row['aadhaar_number']}</td>
                <td>{$row['request_date']}</td>
                <td>
                    <form action='' method='POST'>
                        <input type='hidden' name='sr' value='{$row['sr']}'>
                        <input type='submit' name='rejected' class='btn btn-danger' value='Rejected' disabled>
                    </form>
                </td>
            </tr>";
        }
        echo "</table></div>";
    }
    ?>
</div>
</body>
</html>
?>




<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Panel</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

<style>
        *{
            padding: 0;
            margin: 0;
            box-sizing: border-box;
        }
        /* body {
            display: flex;
            height: 100vh;
        } */

        .residential-content {
            /* padding:0 20px; */
            margin:0 auto;
            width: 80%;
            height: 85%;
            overflow-y: scroll;
            border-bottom: 1px solid black;
        }

        input[type='button']{
            padding: 5px 26px;
            background-color: blue;
            color: white;
            border: none;
            border-radius: 5px;
        }
    </style>

</head>
<body>
   
<?php
   if(isset($_GET['key']) && $_GET['key']=='Residential Pendings'){
   echo "
   <div class='residential-content'>
       <table class='table table-bordered'>
           <tr class='table-dark'>
               <th>sr</th>
               <th>Name</th>
               <th>Village</th>
               <th>Aadhar No</th>
               <th>Token No</th>
               <th>Review</th>
           </tr>";

while ($row = mysqli_fetch_assoc($result)) {
   echo "
           <tr>
               <td>{$row['sr']}</td>
               <td>{$row['full_name']}</td>
               <td>{$row['village']}</td>
               <td>{$row['aadhaar_number']}</td>
               <td>{$row['token_no']}</td>
               <td><a href='../view_application.php?token_no={$row['token_no']}' class='btn btn-primary'>Review</a></td>
           </tr>";
}

echo " </table>
</div>";
   }

   if(isset($_GET['key']) && $_GET['key']=='Residential Approved'){
    $sql = "SELECT * FROM residential_certificates WHERE status='approved' ORDER BY sr DESC";
    $result = mysqli_query($conn, $sql);
    echo "
    <div class='residential-content'>
        <table class='table table-bordered'>
            <tr class='table-dark'>
                <th>sr</th>
                <th>Name</th>
                <th>Village</th>
                <th>Aadhar No</th>
                <th>Token No</th>
                <th>Requested Date</th>
                <th>Action </th>
            </tr>";
 
 while ($row = mysqli_fetch_assoc($result)) {
    $token_no=$row['token_no'];
    $pdf_url = "http://localhost" . str_replace("C:/xampp/htdocs", "", $row['pdf_file_path']);
    echo "
            <tr>
                <td>{$row['sr']}</td>
                <td>{$row['full_name']}</td>
                <td>{$row['village']}</td>
                <td>{$row['aadhaar_number']}</td>
                <td>{$row['token_no']}</td>
                <td>{$row['request_date']}</td>
                <td>
                <a href='$pdf_url' class='download-btn-enabled'>Open</a>
                </td>
            </tr>";
 }
 
 echo " </table>
 </div>";
    }

    if(isset($_GET['key']) && $_GET['key']=='Residential Rejected'){
        $sql = "SELECT * FROM residential_certificates WHERE status='rejected'";
        $result = mysqli_query($conn, $sql);
        echo "
        <div class='residential-content'>
            <table class='table table-bordered'>
                <tr class='table-dark'>
                    <th>sr</th>
                    <th>Name</th>
                    <th>Village</th>
                    <th>Aadhar no</th>
                    <th>Requested date </th>
                    <th>Action</th>
                </tr>";
     
     while ($row = mysqli_fetch_assoc($result)) {
        echo "
                <tr>
                    <td>{$row['sr']}</td>
                    <td>{$row['full_name']}</td>
                    <td>{$row['village']}</td>
                    <td>{$row['aadhaar_number']}</td>
                    <td>{$row['request_date']}</td>
                    <td>

                       <form action='' method='POST'>
                        <input type='hidden' name='sr' value='{$row['sr']}'>
                        <input type='submit' name='rejected' class='btn btn-danger'  value='Rejected' disabled>                       
                       </form>
                      
                       </td>
                </tr>";
     }
     
     echo " </table>
     </div>";
        }
?>


</body>

</html>