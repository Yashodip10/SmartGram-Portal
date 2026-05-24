<?php
include '../database/db.php';
    // if(isset($_POST['user_id'])){
        $sql = "SELECT * from document_requests where user_id='vijay'
";
$result = mysqli_query($conn, $sql);

echo "
<div class='marriage-content'>
<table class='table table-bordered'>
<tr class='bg-dark'>
<th>ID</th>
               <th>Service</th>
               <th>Stutas</th>
           </tr>";

           while ($row = mysqli_fetch_assoc($result)) {
            $token_no=$row['token_no'];
            $service_name=$row['service_name'];
            $status=$row['status'];
            $application_form_path="http://localhost" . str_replace("C:/xampp/htdocs", "", $row['application_form']);
            $view_url="view_birth_application.php?token_no=$token_no";
   echo "
           <tr>
               <td>{$row['sr']}</td>
               <td>{$service_name}</td>
               <td>{$status}</td>
               <td>
               <a href='$view_url' class='btn btn-primary btn-sm'>View Application</a>
               <a href='$application_form_path' class='btn btn-success btn-sm' target='_blank'>Download PDF</a>
               </td>
           </tr>";
}


echo "  </table>
   </div>";
// }
   ?>